@extends('layouts.app')
@section('title', 'Pesanan & Pembayaran')
@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4"><div><span class="text-muted text-uppercase small fw-semibold">Area kasir</span><h4 class="mb-0 mt-1">Pesanan &amp; Pembayaran</h4></div><a href="{{ route('cashier.pos') }}" class="btn btn-primary"><i class="bx bx-cart-add me-1"></i>Buat order POS</a></div>
<div class="card mb-4"><div class="card-header"><div><h5 class="mb-1">Menunggu pembayaran tunai</h5><small class="text-muted">Order QR tampil di layar dapur setelah kasir mengonfirmasi uang diterima.</small></div></div>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Pesanan</th><th>Meja</th><th>Item</th><th>Metode</th><th>Total</th><th>Aksi</th></tr></thead><tbody>
  @forelse($pendingOrders as $order)<tr><td><strong>{{ $order->order_code }}</strong><div class="small text-muted">{{ $order->created_at->format('d M H:i') }} · {{ $order->customer_name }}</div></td><td>{{ $order->table?->table_number ?? 'Walk-in' }}</td><td><div class="small">@foreach($order->items as $item)<div>{{ $item->qty }}× {{ $item->menu->name }}</div>@endforeach</div></td><td><span class="badge bg-label-{{ $order->payment_method === 'cash' ? 'warning' : 'info' }}">{{ ucfirst($order->payment_method) }}</span></td><td class="fw-semibold">Rp {{ number_format($order->total_amount,0,',','.') }}</td><td>
    @if($order->payment_method === 'cash')<form method="POST" action="{{ route('cashier.confirm',$order) }}" onsubmit="return confirm('Konfirmasi uang tunai sudah diterima?')">@csrf<button class="btn btn-sm btn-success"><i class="bx bx-check me-1"></i>Terima tunai</button></form>
    @else<span class="small text-muted">Menunggu gateway</span>@endif
  </td></tr>
  @empty<tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada pembayaran yang perlu dikonfirmasi.</td></tr>@endforelse
  </tbody></table></div>
</div>
<div class="card"><div class="card-header"><h5 class="mb-0">Transaksi terbaru yang terbayar</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kode</th><th>Meja</th><th>Waktu</th><th>Pembayaran</th><th>Total</th><th></th></tr></thead><tbody>
  @forelse($recentOrders as $order)<tr><td>{{ $order->order_code }}</td><td>{{ $order->table?->table_number ?? 'Walk-in' }}</td><td>{{ $order->created_at->format('d M H:i') }}</td><td>{{ ucfirst($order->payment_method) }}</td><td>Rp {{ number_format($order->total_amount,0,',','.') }}</td><td><a href="{{ route('cashier.receipt',$order) }}" class="btn btn-xs btn-outline-primary"><i class="bx bx-printer me-1"></i>Struk</a></td></tr>
  @empty<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pembayaran sukses.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
