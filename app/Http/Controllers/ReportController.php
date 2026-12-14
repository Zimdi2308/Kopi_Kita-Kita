<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function dates(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        return [$data['from'] ?? now()->toDateString(), $data['to'] ?? now()->toDateString()];
    }

    public function index(Request $request): View
    {
        [$from, $to] = $this->dates($request);
        $orders = Order::with(['table', 'items.menu', 'user'])->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
        return view('admin.reports.index', [
            'from' => $from, 'to' => $to,
            'orders' => (clone $orders)->latest()->paginate(25)->withQueryString(),
            'revenue' => (clone $orders)->sum('total_amount'),
            'orderCount' => (clone $orders)->count(),
            'byMethod' => (clone $orders)->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
                ->groupBy('payment_method')->get(),
            'topMenus' => DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->join('menus', 'menus.id', '=', 'order_items.menu_id')->where('orders.payment_status', 'paid')
                ->whereDate('orders.created_at', '>=', $from)->whereDate('orders.created_at', '<=', $to)
                ->select('menus.name', DB::raw('SUM(order_items.qty) as quantity'), DB::raw('SUM(order_items.subtotal) as revenue'))
                ->groupBy('menus.id', 'menus.name')->orderByDesc('quantity')->limit(8)->get(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to] = $this->dates($request);
        $orders = Order::with(['table', 'user'])->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)->oldest()->get();
        return response()->streamDownload(function () use ($orders) {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Kode', 'Tanggal', 'Meja', 'Kasir', 'Sumber', 'Pembayaran', 'Total']);
            foreach ($orders as $order) {
                fputcsv($stream, [
                    $order->order_code, $order->created_at->format('Y-m-d H:i'),
                    $order->table?->table_number ?? '-', $order->user?->name ?? '-',
                    $order->source, $order->payment_method, $order->total_amount,
                ]);
            }
            fclose($stream);
        }, 'laporan-omzet.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
