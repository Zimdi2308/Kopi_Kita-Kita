@extends('layouts.app')

@section('title', 'Pesanan & Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <span class="text-muted text-uppercase small fw-semibold">Area kasir</span>
        <h4 class="mb-1 mt-1">Pesanan &amp; Pembayaran</h4>
        <p class="text-muted mb-0">Pantau pembayaran tunai dan transaksi yang sudah tercatat.</p>
    </div>
    <a href="{{ route('cashier.pos') }}" class="btn btn-primary"><i class="bx bx-cart-add me-1"></i>Buat order POS</a>
</div>

@if (session('receipt_order_id'))
    <div class="d-flex justify-content-end mb-3">
        <a class="btn btn-outline-primary" href="{{ route('cashier.receipt', session('receipt_order_id')) }}">
            <i class="bx bx-printer me-1"></i>Buka struk terakhir
        </a>
    </div>
@endif

<section class="card mb-4" aria-labelledby="pending-title">
    <div class="card-header d-flex justify-content-between align-items-start gap-3">
        <div>
            <h5 class="mb-1" id="pending-title">Menunggu pembayaran tunai</h5>
            <p class="text-muted small mb-0">Konfirmasi setelah uang diterima. Pesanan kemudian masuk ke antrean dapur.</p>
        </div>
        <span class="badge bg-label-warning">{{ $pendingOrders->count() }} menunggu</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Pesanan</th><th>Meja</th><th>Item</th><th>Total</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($pendingOrders as $order)
                    <tr>
                        <td><strong class="d-block">{{ $order->order_code }}</strong><span class="small text-muted">{{ $order->localCreatedAt()->format('d M Y H:i') }} · {{ $order->customer_name ?: 'Pelanggan' }}</span></td>
                        <td>{{ $order->table?->table_number ?? 'Walk-in' }}</td>
                        <td>
                            @foreach ($order->items as $item)
                                <div class="small">{{ $item->qty }} × {{ $item->menu->name }}</div>
                            @endforeach
                        </td>
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('cashier.confirm', $order) }}" onsubmit="return confirm('Konfirmasi uang tunai sudah diterima?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success text-nowrap"><i class="bx bx-check me-1"></i>Terima tunai</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada pembayaran tunai yang perlu dikonfirmasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card" aria-labelledby="paid-title">
    <div class="card-header">
        <h5 class="mb-1" id="paid-title">Transaksi terbaru</h5>
        <p class="text-muted small mb-0">Pembayaran berhasil dan status pesanan saat ini. Waktu ditampilkan sesuai zona {{ config('app.display_timezone') }}.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Meja</th><th>Waktu</th><th>Pembayaran</th><th>Status pesanan</th><th>Total</th><th class="text-end">Struk</th></tr></thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    @php($status = ['antri' => 'Antrean', 'dimasak' => 'Dimasak', 'siap_saji' => 'Siap saji', 'selesai' => 'Selesai'][$order->order_status] ?? $order->order_status)
                    <tr @class(['table-success' => session('receipt_order_id') == $order->id])>
                        <td><strong class="d-block text-nowrap">{{ $order->order_code }}</strong><span class="small text-muted">{{ $order->source === 'pos' ? 'POS manual' : 'QR meja' }}</span></td>
                        <td>{{ $order->table?->table_number ?? 'Walk-in' }}</td>
                        <td class="text-nowrap">{{ $order->localCreatedAt()->format('d M Y H:i') }}</td>
                        <td><span class="badge bg-label-success">{{ $order->payment_method === 'cash' ? 'Tunai' : 'Gateway' }}</span></td>
                        <td><span class="badge bg-label-primary">{{ $status }}</span></td>
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="text-end"><a href="{{ route('cashier.receipt', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bx bx-printer me-1"></i>Struk</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pembayaran berhasil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
