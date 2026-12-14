<?php
namespace App\Services;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function createPaid(array $attributes, array $items, string $method, ?string $reference = null): Order
    {
        return DB::transaction(function () use ($attributes, $items, $method, $reference) {
            $order = $this->createPending($attributes, $items);
            return $this->markPaid($order, $method, $reference);
        });
    }

    public function createPending(array $attributes, array $items): Order
    {
        return DB::transaction(function () use ($attributes, $items) {
            $order = Order::create($attributes + ['total_amount' => 0]);
            $total = 0;
            foreach ($items as $item) {
                $menu = Menu::query()->findOrFail($item['menu_id']);
                $qty = (int) $item['qty'];
                $subtotal = (float) $menu->price * $qty;
                $total += $subtotal;
                $order->items()->create([
                    'menu_id' => $menu->id, 'qty' => $qty,
                    'note' => $item['note'] ?? null, 'price' => $menu->price, 'subtotal' => $subtotal,
                ]);
            }
            $order->update(['total_amount' => $total]);
            return $order->load(['items.menu', 'table']);
        });
    }

    public function assertAvailable(array $items): void
    {
        $required = [];
        $names = [];
        foreach ($items as $item) {
            $menu = Menu::with('ingredients')->findOrFail($item['menu_id']);
            if (! $menu->is_available) {
                throw ValidationException::withMessages(['items' => $menu->name.' sedang tidak tersedia.']);
            }
            if ($menu->ingredients->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Resep bahan untuk '.$menu->name.' belum diatur.']);
            }
            foreach ($menu->ingredients as $ingredient) {
                $required[$ingredient->id] = ($required[$ingredient->id] ?? 0) + (float) $ingredient->pivot->qty_needed * (int) $item['qty'];
                $names[$ingredient->id] = $ingredient->name;
            }
        }
        foreach ($required as $ingredientId => $quantity) {
            $ingredient = Ingredient::findOrFail($ingredientId);
            if ((float) $ingredient->stock < $quantity) {
                throw ValidationException::withMessages(['items' => 'Stok '.$names[$ingredientId].' tidak cukup untuk pesanan ini.']);
            }
        }
    }

    public function markPaid(Order $order, string $method, ?string $reference = null): Order
    {
        return DB::transaction(function () use ($order, $method, $reference) {
            $locked = Order::query()->with(['items.menu.ingredients'])->lockForUpdate()->findOrFail($order->id);
            if ($locked->payment_status === 'paid') {
                return $locked;
            }
            foreach ($locked->items as $item) {
                $recipe = $item->menu->ingredients;
                if ($recipe->isEmpty()) {
                    throw ValidationException::withMessages(['items' => 'Resep bahan untuk '.$item->menu->name.' belum diatur.']);
                }
                foreach ($recipe as $ingredient) {
                    $needed = (float) $ingredient->pivot->qty_needed * $item->qty;
                    $stock = Ingredient::query()->lockForUpdate()->findOrFail($ingredient->id);
                    if ((float) $stock->stock < $needed) {
                        throw ValidationException::withMessages(['items' => 'Stok '.$stock->name.' tidak cukup untuk pesanan ini.']);
                    }
                    $stock->decrement('stock', $needed);
                }
            }
            $locked->update([
                'payment_method' => $method, 'payment_status' => 'paid', 'order_status' => 'antri',
                'pg_ref' => $reference ?: $locked->pg_ref,
            ]);
            return $locked->fresh(['items.menu', 'table']);
        });
    }
}
