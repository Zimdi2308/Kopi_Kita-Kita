<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(string $orderCode): View|RedirectResponse
    {
        $order = Order::with(['items.menu', 'table'])->where('order_code', $orderCode)->firstOrFail();
        if ($order->payment_status === 'paid') {
            return redirect()->route('order.track', $order->order_code);
        }
        abort_unless($order->payment_method === 'midtrans', 404);

        $token = null;
        $redirectUrl = null;
        $configured = (bool) config('services.midtrans.server_key');
        if ($configured) {
            if ($order->pg_ref) {
                $token = $order->pg_ref;
            } else {
                $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                    ->acceptJson()->post(config('services.midtrans.snap_url'), [
                        'transaction_details' => [
                            'order_id' => $order->order_code,
                            'gross_amount' => (int) round((float) $order->total_amount),
                        ],
                        'item_details' => $order->items->map(fn ($item) => [
                            'id' => (string) $item->menu_id, 'price' => (int) round((float) $item->price),
                            'quantity' => $item->qty, 'name' => Str::limit($item->menu->name, 50, ''),
                        ])->all(),
                        'customer_details' => ['first_name' => $order->customer_name ?: 'Pelanggan'],
                        'callbacks' => ['finish' => route('order.track', $order->order_code)],
                    ]);
                if (! $response->successful() || ! $response->json('token')) {
                    return redirect()->route('order.track', $order->order_code)
                        ->with('error', 'Gateway belum dapat membuat transaksi. Periksa kunci sandbox Midtrans.');
                }
                $token = $response->json('token');
                $redirectUrl = $response->json('redirect_url');
                $order->update(['pg_ref' => $token]);
            }
        }

        return view('storefront.payment', [
            'order' => $order, 'configured' => $configured, 'snapToken' => $token,
            'redirectUrl' => $redirectUrl, 'publicKey' => config('services.midtrans.public_key'),
        ]);
    }

    public function demo(Order $order, OrderService $orders): RedirectResponse
    {
        abort_unless(! config('services.midtrans.server_key') && $order->payment_method === 'midtrans', 404);
        $orders->markPaid($order, 'midtrans_demo', 'DEMO-'.$order->order_code);
        return redirect()->route('order.track', $order->order_code)->with('success', 'Pembayaran demo berhasil.');
    }

    public function notification(Request $request, OrderService $orders): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
        ]);
        $signatureKeys = array_values(array_unique(array_filter([
            config('services.midtrans.signature_key'),
            config('services.midtrans.server_key'),
        ])));
        $validSignature = false;
        foreach ($signatureKeys as $signatureKey) {
            $signature = hash('sha512', $data['order_id'].$data['status_code'].$data['gross_amount'].$signatureKey);
            if (hash_equals($signature, $data['signature_key'])) {
                $validSignature = true;
                break;
            }
        }
        abort_unless($validSignature, 403);
        $order = Order::where('order_code', $data['order_id'])->firstOrFail();
        if ($this->isSuccessful($request->all())) {
            $orders->markPaid($order, 'midtrans', $request->input('transaction_id'));
        } elseif (in_array($data['transaction_status'], ['expire', 'cancel', 'deny'], true)) {
            $order->update(['payment_status' => 'failed']);
        }
        return response()->json(['ok' => true]);
    }

    public function refresh(string $orderCode, OrderService $orders): RedirectResponse
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        if ($order->payment_status !== 'paid' && config('services.midtrans.server_key')) {
            $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()->get(config('services.midtrans.status_url').'/'.rawurlencode($order->order_code).'/status');
            if ($response->successful() && $this->isSuccessful($response->json())) {
                $orders->markPaid($order, 'midtrans', $response->json('transaction_id'));
            }
        }
        return redirect()->route('order.track', $order->order_code);
    }

    private function isSuccessful(array $transaction): bool
    {
        $status = strtolower($transaction['transaction_status'] ?? '');
        $fraudStatus = strtolower($transaction['fraud_status'] ?? '');
        $fraudAllowed = $fraudStatus === '' || $fraudStatus === 'accept';

        return in_array($status, ['settlement', 'capture'], true) && $fraudAllowed;
    }
}
