<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(): View
    {
        return view('admin.purchases.index', [
            'suppliers' => Supplier::orderBy('name')->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
            'purchases' => Purchase::with(['supplier', 'user', 'details.ingredient'])->latest()->limit(20)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => ['required', 'distinct', 'exists:ingredients,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.buy_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            $total = collect($data['items'])->sum(fn ($item) => (float) $item['qty'] * (float) $item['buy_price']);
            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'], 'user_id' => auth()->id(),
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
}
