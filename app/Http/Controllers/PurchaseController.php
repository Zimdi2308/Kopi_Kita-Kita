<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(): View
    {
        return view('admin.purchases.index', [
            'ingredients' => Ingredient::orderBy('name')->get(),
            'purchases' => Purchase::with(['supplier', 'user', 'details.ingredient'])->latest()->limit(20)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier' => ['required', 'string', 'max:255'],
            'purchase_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => ['required', 'distinct', 'exists:ingredients,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.buy_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            $total = collect($data['items'])->sum(fn ($item) => (float) $item['qty'] * (float) $item['buy_price']);
            $supplier = Supplier::firstOrCreate(['name' => trim($data['supplier'])]);
            $purchase = Purchase::create([
                'supplier_id' => $supplier->id, 'user_id' => auth()->id(),
                'purchase_date' => $data['purchase_date'], 'note' => $data['note'] ?? null,
                'total_amount' => $total,
            ]);
            foreach ($data['items'] as $item) {
                $ingredient = Ingredient::query()->lockForUpdate()->findOrFail($item['ingredient_id']);
                $subtotal = (float) $item['qty'] * (float) $item['buy_price'];
                $purchase->details()->create([
                    'ingredient_id' => $ingredient->id, 'qty' => $item['qty'],
                    'buy_price' => $item['buy_price'], 'subtotal' => $subtotal,
                ]);
                $ingredient->increment('stock', $item['qty']);
            }
        });

        return redirect()->route('purchases.index')->with('success', 'Restock tersimpan dan stok bahan sudah bertambah.');
    }

    public function update(Request $request, Purchase $purchase): RedirectResponse
    {
        $data = $request->validate([
            'supplier' => ['required', 'string', 'max:255'],
            'purchase_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => ['required', 'distinct', 'exists:ingredients,id'],
            'items.*.qty' => ['required', 'numeric', 'decimal:0,3', 'gt:0'],
            'items.*.buy_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $purchase) {
            $lockedPurchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);
            $oldDetails = $lockedPurchase->details()->lockForUpdate()->get();
            $oldQuantities = $oldDetails->groupBy('ingredient_id')->map(fn ($details) => $details->sum(fn ($detail) => (float) $detail->qty));
            $newQuantities = collect($data['items'])->groupBy('ingredient_id')->map(fn ($items) => $items->sum(fn ($item) => (float) $item['qty']));
            $ingredientIds = $oldQuantities->keys()->merge($newQuantities->keys())->unique()->sort()->values();
            $ingredients = Ingredient::query()->whereIn('id', $ingredientIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($ingredientIds as $ingredientId) {
                $delta = (float) $newQuantities->get($ingredientId, 0) - (float) $oldQuantities->get($ingredientId, 0);
                if ((float) $ingredients[$ingredientId]->stock + $delta < -0.0005) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$ingredients[$ingredientId]->name} sudah terpakai. Pembelian ini tidak bisa dikurangi atau dihapus sebanyak itu.",
                    ]);
                }
            }

            foreach ($ingredientIds as $ingredientId) {
                $ingredient = $ingredients[$ingredientId];
                $delta = (float) $newQuantities->get($ingredientId, 0) - (float) $oldQuantities->get($ingredientId, 0);
                $ingredient->stock = max(0, (float) $ingredient->stock + $delta);
                $ingredient->save();
            }

            $total = collect($data['items'])->sum(fn ($item) => (float) $item['qty'] * (float) $item['buy_price']);
            $supplier = Supplier::firstOrCreate(['name' => trim($data['supplier'])]);
            $lockedPurchase->update([
                'supplier_id' => $supplier->id,
                'purchase_date' => $data['purchase_date'],
                'note' => $data['note'] ?? null,
                'total_amount' => $total,
            ]);
            $lockedPurchase->details()->delete();

            foreach ($data['items'] as $item) {
                $lockedPurchase->details()->create([
                    'ingredient_id' => $item['ingredient_id'],
                    'qty' => $item['qty'],
                    'buy_price' => $item['buy_price'],
                    'subtotal' => (float) $item['qty'] * (float) $item['buy_price'],
                ]);
            }
        });

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil diperbarui dan stok bahan disesuaikan.');
    }

    public function destroy(Purchase $purchase): RedirectResponse
    {
        DB::transaction(function () use ($purchase) {
            $lockedPurchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);
            $details = $lockedPurchase->details()->lockForUpdate()->get();
            $quantities = $details->groupBy('ingredient_id')->map(fn ($items) => $items->sum(fn ($item) => (float) $item->qty));
            $ingredients = Ingredient::query()->whereIn('id', $quantities->keys())->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($quantities as $ingredientId => $qty) {
                if ((float) $ingredients[$ingredientId]->stock - (float) $qty < -0.0005) {
                    throw ValidationException::withMessages([
                        'purchase' => "Stok {$ingredients[$ingredientId]->name} sudah terpakai. Pembelian ini tidak bisa dihapus.",
                    ]);
                }
            }

            foreach ($quantities as $ingredientId => $qty) {
                $ingredient = $ingredients[$ingredientId];
                $ingredient->stock = max(0, (float) $ingredient->stock - (float) $qty);
                $ingredient->save();
            }

            $lockedPurchase->delete();
        });

        return redirect()->route('purchases.index')->with('success', 'Pembelian dihapus dan stok bahan disesuaikan.');
    }
}
