<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function index(): View
    {
        return view('kitchen.orders', [
            'orders' => Order::with(['table', 'items.menu'])
                ->where('payment_status', 'paid')
                ->whereIn('order_status', ['antri', 'dimasak', 'siap_saji'])
                ->oldest()->get(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['order_status' => ['required', Rule::in(['antri', 'dimasak', 'siap_saji', 'selesai'])]]);
        abort_unless($order->payment_status === 'paid', 422);
        $order->update($data);
        if ($data['order_status'] === 'selesai' && $order->table_id) {
            $activeOrders = Order::where('table_id', $order->table_id)
                ->whereNotIn('order_status', ['selesai', 'dibatalkan'])->exists();
            if (! $activeOrders) {
                $order->table()->update(['status' => 'available']);
            }
        }
        return back()->with('success', 'Status pesanan '.$order->order_code.' diperbarui.');
    }
}
