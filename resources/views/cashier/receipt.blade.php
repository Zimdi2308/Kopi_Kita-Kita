@extends('layouts.app')

@section('title', 'Struk '.$order->order_code)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print"><a href="{{ route('cashier.orders') }}" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i>Kembali</a><button onclick="window.print()" class="btn btn-primary"><i class="bx bx-printer me-1"></i>Cetak struk</button></div>
<div class="card receipt"><div class="card-body p-4">
  <div class="text-center mb-4"><span class="avatar mb-2"><span class="avatar-initial rounded bg-label-success"><i class="bx bx-coffee fs-3"></i></span></span><h4 class="mb-1">KopiKita</h4><p class="text-muted mb-0">Struk pembayaran</p></div>
  <div class="d-flex justify-content-between"><span>Kode</span><strong>{{ $order->order_code }}</strong></div><div class="d-flex justify-content-between"><span>Waktu</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div><div class="d-flex justify-content-between"><span>Meja</span><span>{{ $order->table?->table_number ?? 'Walk-in' }}</span></div><div class="d-flex justify-content-between"><span>Kasir</span><span>{{ $order->user?->name ?? 'Pelanggan QR' }}</span></div>
  <hr>
  <div class="mb-3">
    @foreach ($order->items as $item)
      <div class="d-flex justify-content-between">
        <span>{{ $item->qty }} × {{ $item->menu->name }}</span>
        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
      </div>
      @if ($item->note)
        <small class="text-muted">{{ $item->note }}</small>
      @endif
    @endforeach
  </div>
  <hr>
  <div class="d-flex justify-content-between"><span>Pembayaran</span><strong>{{ ucfirst($order->payment_method) }}</strong></div><div class="d-flex justify-content-between fs-5 mt-2"><strong>Total</strong><strong>Rp {{ number_format($order->total_amount,0,',','.') }}</strong></div><div class="text-center text-muted small mt-4">Terima kasih atas kunjungan Anda.</div>
</div></div>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ route('cashier.orders') }}" class="btn btn-outline-secondary">
        <i class="bx bx-arrow-back me-1"></i>Kembali
    </a>
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bx bx-printer me-1"></i>Cetak struk
    </button>
</div>

<div class="card receipt">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <span class="avatar mb-2">
                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-coffee fs-3"></i></span>
            </span>
            <h4 class="mb-1">KopiKita</h4>
            <p class="text-muted mb-0">Struk pembayaran</p>
        </div>

        <div class="d-flex justify-content-between"><span>Kode</span><strong>{{ $order->order_code }}</strong></div>
        <div class="d-flex justify-content-between"><span>Waktu</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="d-flex justify-content-between"><span>Meja</span><span>{{ $order->table?->table_number ?? 'Walk-in' }}</span></div>
        <div class="d-flex justify-content-between"><span>Kasir</span><span>{{ $order->user?->name ?? 'Pelanggan QR' }}</span></div>

        <hr>
        <div class="mb-3">
            @foreach ($order->items as $item)
                <div class="d-flex justify-content-between">
                    <span>{{ $item->qty }} × {{ $item->menu->name }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($item->note)
                    <small class="text-muted">{{ $item->note }}</small>
                @endif
            @endforeach
        </div>
        <hr>

        <div class="d-flex justify-content-between"><span>Pembayaran</span><strong>{{ ucfirst($order->payment_method) }}</strong></div>
        <div class="d-flex justify-content-between fs-5 mt-2">
            <strong>Total</strong>
            <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
        </div>
        <div class="text-center text-muted small mt-4">Terima kasih atas kunjungan Anda.</div>
    </div>
</div>
@endsection
