@extends('layouts.app')
@section('title', 'Antrean Dapur')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4"><div><span class="text-muted text-uppercase small fw-semibold">Layar produksi</span><h4 class="mb-0 mt-1">Antrean Dapur</h4><p class="text-muted mb-0">Pesanan dibuka ke dapur setelah pembayaran terkonfirmasi.</p></div><span class="badge bg-label-primary px-3 py-2">{{ $orders->count() }} pesanan aktif</span></div>
<div class="row g-4">
  @forelse($orders as $order)
    @php($nextStatus = ['antri' => 'dimasak', 'dimasak' => 'siap_saji', 'siap_saji' => 'selesai'][$order->order_status] ?? 'selesai')
    @php($nextLabel = ['antri' => 'Mulai masak', 'dimasak' => 'Tandai siap saji', 'siap_saji' => 'Selesaikan pesanan'][$order->order_status] ?? 'Selesai')
    <div class="col-xl-4 col-md-6"><div class="card pos-order-card h-100"><div class="card-header d-flex justify-content-between align-items-start"><div><span class="fw-bold d-block">{{ $order->order_code }}</span><small class="text-muted">{{ $order->localCreatedAt()->format('H:i') }} · {{ $order->table?->table_number ? 'Meja '.$order->table->table_number : 'Walk-in' }}</small></div><span class="badge bg-label-{{ $order->order_status === 'antri' ? 'warning' : ($order->order_status === 'siap_saji' ? 'success' : 'primary') }}">{{ ['antri'=>'Antrean','dimasak'=>'Dimasak','siap_saji'=>'Siap saji'][$order->order_status] ?? $order->order_status }}</span></div>
      <div class="card-body"><div class="mb-3">@foreach($order->items as $item)<div class="d-flex justify-content-between border-bottom py-2"><div><strong>{{ $item->qty }}× {{ $item->menu->name }}</strong>@if($item->note)<div class="small text-danger">Catatan: {{ $item->note }}</div>@endif</div><i class="bx bx-food-menu text-muted"></i></div>@endforeach</div><div class="small text-muted mb-3">Pemesan: {{ $order->customer_name ?: 'Pelanggan' }}</div>
        <form action="{{ route('kitchen.update',$order) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="order_status" value="{{ $nextStatus }}"><button class="btn btn-primary w-100"><i class="bx bx-check me-1"></i>{{ $nextLabel }}</button></form>
      </div></div></div>
  @empty<div class="col-12"><div class="card"><div class="card-body text-center py-5"><i class="bx bx-bowl-hot fs-1 text-success"></i><h5 class="mt-3">Belum ada antrean</h5><p class="text-muted mb-0">Pesanan berbayar akan muncul di sini otomatis.</p></div></div></div>@endforelse
</div>
@endsection
