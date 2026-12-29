<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\User;
use App\Support\BusinessTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('cashier.orders');
        }
        if (auth()->user()->role === 'dapur') {
            return redirect()->route('kitchen.orders');
        }

        $today = BusinessTime::now()->toDateString();
        [$start, $end] = BusinessTime::utcRange($today, $today);
        $sales = Order::query()->where('payment_status', 'paid')->where('created_at', '>=', $start)->where('created_at', '<', $end);
        $topMenus = DB::table('order_items')->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')->where('orders.created_at', '>=', $start)->where('orders.created_at', '<', $end)
            ->select('menus.name', DB::raw('SUM(order_items.qty) as quantity'))
            ->groupBy('menus.id', 'menus.name')->orderByDesc('quantity')->limit(5)->get();

        return view('dashboard', [
            'categoryCount' => Category::count(), 'menuCount' => Menu::count(),
            'ingredientCount' => Ingredient::count(), 'supplierCount' => Supplier::count(),
            'tableCount' => DiningTable::count(), 'userCount' => User::count(),
            'salesToday' => (float) (clone $sales)->sum('total_amount'),
            'ordersToday' => (clone $sales)->count(),
            'pendingOrders' => Order::where('payment_status', 'pending')->count(),
            'lowStock' => Ingredient::whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->limit(6)->get(),
            'recentOrders' => Order::with(['table', 'items.menu'])->latest()->limit(7)->get(),
            'topMenus' => $topMenus,
        ]);
    }
}
