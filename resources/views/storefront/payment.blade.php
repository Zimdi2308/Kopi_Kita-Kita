@extends('layouts.storefront')
@section('title', 'Pembayaran '.$order->order_code)
@section('content')
<header class="pos-store-header"><div class="container-xxl py-3"><a href="{{ route('order.track',$order->order_code) }}" class="text-decoration-none text-dark"><i class="bx bx-left-arrow-alt me-1"></i>Kembali ke status pesanan</a></div></header>
<main class="container-xxl py-5"><div class="row justify-content-center"><div class="col-lg-6"><div class="card"><div class="card-body p-4 p-lg-5">
  <div class="text-center"><span class="avatar avatar-xl"><span class="avatar-initial rounded-circle bg-label-primary"><i class="bx bx-credit-card fs-1"></i></span></span><h3 class="mt-3 mb-1">Pembayaran Gateway</h3><p class="text-muted">Pesanan {{ $order->order_code }}</p></div>
  <div class="d-flex justify-content-between py-3 border-top"><span>Total tagihan</span><strong class="fs-4">Rp {{ number_format($order->total_amount,0,',','.') }}</strong></div>
  @if($configured)
    <p class="small text-muted">Pembayaran diproses melalui Midtrans Snap Sandbox.</p>
    <button id="pay-button" class="btn btn-primary btn-lg w-100"><i class="bx bx-lock-alt me-1"></i>Bayar dengan Midtrans</button>
    <div class="text-center mt-3"><a href="{{ route('payment.refresh',$order->order_code) }}" class="small">Saya sudah membayar · periksa status</a></div>
  @else
    <div class="alert alert-info"><strong>Mode demo lokal aktif.</strong><br>Untuk memakai Midtrans Snap, isi <code>MIDTRANS_SERVER_KEY</code> dan <code>MIDTRANS_CLIENT_KEY</code> di file <code>.env</code>.</div>
    <form action="{{ route('payment.demo',$order->order_code) }}" method="POST">@csrf<button class="btn btn-success btn-lg w-100"><i class="bx bx-check-circle me-1"></i>Simulasikan pembayaran sukses</button></form>
  @endif
  <div class="mt-4 small text-muted">Item pesanan:
    @foreach($order->items as $item)<div class="d-flex justify-content-between mt-2"><span>{{ $item->qty }}× {{ $item->menu->name }}</span><span>Rp {{ number_format($item->subtotal,0,',','.') }}</span></div>@endforeach
  </div>
</div></div></div></div></main>
@if($configured && $snapToken)
  <script src="{{ config('services.midtrans.snap_js_url') }}?client-key={{ $publicKey }}"></script>
  <script>
    document.getElementById('pay-button').addEventListener('click', function () {
      window.snap.pay(@json($snapToken), {
        onSuccess: function () { window.location.href = @json(route('payment.refresh',$order->order_code)); },
        onPending: function () { window.location.href = @json(route('order.track',$order->order_code)); },
        onError: function () { window.location.href = @json(route('order.track',$order->order_code)); },
        onClose: function () { window.location.href = @json(route('order.track',$order->order_code)); }
      });
    });
  </script>
@endif
@endsection
