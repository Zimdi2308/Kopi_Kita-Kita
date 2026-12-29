<?php

namespace App\Http\Controllers;

use App\Models\DiningTable;
use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\BusinessTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function menu(string $token): View
    {
        $table = DiningTable::where('qr_token', $token)->firstOrFail();
        return view('storefront.menu', [
            'table' => $table,
            'categories' => \App\Models\Category::with(['menus' => fn ($query) => $query->where('is_available', true)->orderBy('name')])->orderBy('name')->get(),
            'cartCount' => collect(session()->get('cart.'.$table->id, []))->sum('qty'),
        ]);
    }

    public function add(Request $request, string $token): RedirectResponse
    {
        $table = DiningTable::where('qr_token', $token)->firstOrFail();
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:30'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);
        $menu = Menu::where('is_available', true)->findOrFail($data['menu_id']);
        $key = 'cart.'.$table->id;
        $cart = session()->get($key, []);
        $id = (string) $menu->id;
        $cart[$id] = [
            'menu_id' => $menu->id,
            'qty' => (int) ($cart[$id]['qty'] ?? 0) + (int) ($data['qty'] ?? 1),
            'note' => $data['note'] ?? ($cart[$id]['note'] ?? ''),
        ];
        session()->put($key, $cart);
        return back()->with('success', $menu->name.' ditambahkan ke keranjang.');
    }

    public function cart(string $token): View
    {
        $table = DiningTable::where('qr_token', $token)->firstOrFail();
        $cart = session()->get('cart.'.$table->id, []);
        $menus = Menu::whereIn('id', collect($cart)->pluck('menu_id'))->get()->keyBy('id');
        $total = collect($cart)->sum(fn ($item) => (float) ($menus[$item['menu_id']]->price ?? 0) * $item['qty']);
        return view('storefront.cart', compact('table', 'cart', 'menus', 'total'));
    }

    public function updateCart(Request $request, string $token): RedirectResponse
    {
        $table = DiningTable::where('qr_token', $token)->firstOrFail();
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.qty' => ['required', 'integer', 'min:0', 'max:30'],
            'items.*.note' => ['nullable', 'string', 'max:300'],
        ]);
        $cart = session()->get('cart.'.$table->id, []);
        foreach ($data['items'] as $id => $item) {
            if (! isset($cart[$id]) || (int) $item['qty'] === 0) {
                unset($cart[$id]);
                continue;
            }
            $cart[$id]['qty'] = (int) $item['qty'];
            $cart[$id]['note'] = $item['note'] ?? '';
        }
        session()->put('cart.'.$table->id, $cart);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function checkout(Request $request, string $token, OrderService $orders): RedirectResponse
    {
        $table = DiningTable::where('qr_token', $token)->firstOrFail();
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'in:cash,midtrans'],
        ]);
        $cart = session()->get('cart.'.$table->id, []);
        if (empty($cart)) {
            return redirect()->route('customer.menu', $token)->with('error', 'Keranjang masih kosong.');
        }
        foreach ($cart as $item) {
            $menu = Menu::withCount('ingredients')->findOrFail($item['menu_id']);
            if ($menu->ingredients_count < 1) {
                return redirect()->route('customer.menu', $token)->with('error', 'Menu '.$menu->name.' belum memiliki resep bahan.');
            }
        }
        $orders->assertAvailable(array_values($cart));

        $order = $orders->createPending([
            'table_id' => $table->id,
            'customer_name' => $data['customer_name'] ?: 'Pelanggan Meja '.$table->table_number,
            'order_code' => 'KK'.BusinessTime::now()->format('ymdHis').Str::upper(Str::random(4)),
            'source' => 'qr',
            'order_status' => 'menunggu_pembayaran',
            'payment_method' => $data['payment_method'],
            'payment_status' => 'pending',
        ], array_values($cart));
        session()->forget('cart.'.$table->id);
        $table->update(['status' => 'occupied']);

        if ($data['payment_method'] === 'midtrans') {
            return redirect()->route('payment.show', $order->order_code);
        }
        return redirect()->route('order.track', $order->order_code)
            ->with('success', 'Pesanan masuk. Silakan minta kasir mengonfirmasi pembayaran tunai.');
    }

    public function track(string $orderCode): View
    {
        $order = Order::with(['table', 'items.menu'])->where('order_code', $orderCode)->firstOrFail();
        return view('storefront.track', compact('order'));
    }

    public function cashierOrders(): View
    {
        return view('cashier.orders', [
            'pendingOrders' => Order::with(['table', 'items.menu'])->where('payment_status', 'pending')->where('payment_method', 'cash')->latest()->get(),
            'recentOrders' => Order::with(['table', 'items.menu'])->where('payment_status', 'paid')->latest()->limit(15)->get(),
        ]);
    }

    public function confirmCash(Order $order, OrderService $orders): RedirectResponse
    {
        abort_unless($order->payment_status === 'pending' && $order->payment_method === 'cash', 422);
        $orders->markPaid($order, 'cash', 'CASH-'.$order->order_code);
        return redirect()->route('cashier.orders')->with('receipt_order_id', $order->id)
            ->with('success', 'Pembayaran diterima. Pesanan masuk ke antrean dapur.');
    }

    public function pos(): View
    {
        return view('cashier.pos', [
            'tables' => DiningTable::orderBy('table_number')->get(),
            'menus' => Menu::with('category')->where('is_available', true)->orderBy('name')->get(),
        ]);
    }

    public function storePos(Request $request, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'table_id' => ['nullable', 'exists:tables,id'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:30'],
            'items.*.note' => ['nullable', 'string', 'max:300'],
        ]);
        foreach ($data['items'] as $item) {
            $menu = Menu::withCount('ingredients')->findOrFail($item['menu_id']);
            if ($menu->ingredients_count < 1) {
                return back()->withInput()->with('error', 'Atur resep bahan untuk '.$menu->name.' sebelum menjual menu ini.');
            }
        }
        $code = 'POS'.BusinessTime::now()->format('ymdHis').Str::upper(Str::random(4));
        $orders->assertAvailable($data['items']);
        $order = $orders->createPaid([
            'table_id' => $data['table_id'] ?? null,
            'user_id' => auth()->id(),
            'customer_name' => $data['customer_name'] ?? null,
            'order_code' => $code,
            'source' => 'pos', 'order_status' => 'menunggu_pembayaran',
            'payment_method' => 'cash', 'payment_status' => 'pending',
        ], $data['items'], 'cash', 'CASH-'.$code);
        if (! empty($data['table_id'])) {
            DiningTable::whereKey($data['table_id'])->update(['status' => 'occupied']);
        }
        return redirect()->route('cashier.orders')->with('receipt_order_id', $order->id)
            ->with('success', 'Pembayaran tunai berhasil. Pesanan POS sudah tercatat dan masuk ke antrean dapur.');
    }

    public function receipt(Order $order): View
    {
        return view('cashier.receipt', ['order' => $order->load(['table', 'user', 'items.menu'])]);
    }
}
