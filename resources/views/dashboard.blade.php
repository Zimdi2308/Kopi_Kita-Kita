@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row mb-4">
  <div class="col-12">
    <div class="card pos-welcome-card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-8">
          <div class="card-body">
            <h5 class="card-title text-primary">Halo, {{ auth()->user()->name }}!</h5>
            <p class="mb-4">Selamat datang di sistem <strong>Point of Sale</strong> dan <strong>Inventaris UMKM</strong> KopiKita. Pantau transaksi, menu, dan persediaan dari satu tempat.</p>
            <div class="d-flex flex-wrap gap-2">
              <a href="{{ route('catalog.index', 'menus') }}" class="btn btn-sm btn-primary"><i class="bx bx-plus me-1"></i> Kelola Menu</a>
              <a href="{{ route('catalog.index', 'tables') }}" class="btn btn-sm btn-outline-primary"><i class="bx bx-qr-scan me-1"></i> Atur Meja QR</a>
              <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-info"><i class="bx bx-package me-1"></i> Catat Restock</a>
            </div>
          </div>
        </div>
        <div class="col-sm-4 text-center">
          <div class="card-body pb-0 px-0 px-md-4">
            <img src="{{ asset('assets/img/illustrations/man-with-laptop.png') }}" height="140" alt="Ilustrasi pengelolaan KopiKita">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
  <div><span class="text-muted text-uppercase small fw-semibold">Ringkasan operasional</span><h4 class="mb-0 mt-1">Dashboard</h4></div>
  <span class="badge bg-label-primary px-3 py-2"><i class="bx bx-calendar me-1"></i>{{ \App\Support\BusinessTime::now()->translatedFormat('l, d F Y') }}</span>
</div>
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="card pos-kpi"><div class="card-body"><div class="d-flex justify-content-between mb-3"><span class="avatar"><span class="avatar-initial rounded bg-label-success"><i class="bx bx-wallet fs-3"></i></span></span><span class="badge bg-label-success">Hari ini</span></div><span class="d-block text-muted mb-1">Omzet terbayar</span><h3 class="card-title mb-0">Rp {{ number_format($salesToday, 0, ',', '.') }}</h3></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card pos-kpi"><div class="card-body"><div class="d-flex justify-content-between mb-3"><span class="avatar"><span class="avatar-initial rounded bg-label-primary"><i class="bx bx-receipt fs-3"></i></span></span><span class="badge bg-label-primary">Hari ini</span></div><span class="d-block text-muted mb-1">Transaksi selesai</span><h3 class="card-title mb-0">{{ $ordersToday }}</h3></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card pos-kpi"><div class="card-body"><div class="d-flex justify-content-between mb-3"><span class="avatar"><span class="avatar-initial rounded bg-label-warning"><i class="bx bx-time-five fs-3"></i></span></span><a href="{{ route('cashier.orders') }}" class="badge bg-label-warning">Lihat</a></div><span class="d-block text-muted mb-1">Menunggu pembayaran</span><h3 class="card-title mb-0">{{ $pendingOrders }}</h3></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card pos-kpi"><div class="card-body"><div class="d-flex justify-content-between mb-3"><span class="avatar"><span class="avatar-initial rounded bg-label-info"><i class="bx bx-food-menu fs-3"></i></span></span><a href="{{ route('catalog.index', 'menus') }}" class="badge bg-label-info">Kelola</a></div><span class="d-block text-muted mb-1">Menu tersedia</span><h3 class="card-title mb-0">{{ $menuCount }}</h3></div></div></div>
</div>
<div class="row g-4 mb-4">
  <div class="col-lg-8"><div class="card h-100"><div class="card-header d-flex justify-content-between align-items-center"><div><h5 class="mb-1">Transaksi terbaru</h5><small class="text-muted">QR meja dan POS manual</small></div><a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary">Laporan</a></div>
    <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kode</th><th>Meja / Sumber</th><th>Pembayaran</th><th>Status</th><th>Total</th></tr></thead><tbody>
      @forelse($recentOrders as $order)
        @php($statusLabel = ['menunggu_pembayaran' => 'Menunggu bayar', 'antri' => 'Antrean', 'dimasak' => 'Dimasak', 'siap_saji' => 'Siap saji', 'selesai' => 'Selesai'][$order->order_status] ?? ucfirst($order->order_status))
        <tr><td><span class="fw-semibold">{{ $order->order_code }}</span><div class="small text-muted">{{ $order->localCreatedAt()->format('H:i') }}</div></td><td>{{ $order->table?->table_number ? 'Meja '.$order->table->table_number : 'Walk-in' }}<div class="small text-muted">{{ strtoupper($order->source) }}</div></td><td>{{ ucfirst($order->payment_method) }}<div class="small text-muted">{{ ucfirst($order->payment_status) }}</div></td><td><span class="badge bg-label-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">{{ $statusLabel }}</span></td><td class="fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td></tr>
      @empty<tr><td colspan="5" class="text-center py-5 text-muted">Belum ada transaksi. Coba pesan dari QR meja atau POS kasir.</td></tr>@endforelse
    </tbody></table></div>
  </div></div>
  <div class="col-lg-4"><div class="card h-100"><div class="card-header"><h5 class="mb-1">Peringatan stok</h5><small class="text-muted">Bahan pada atau di bawah batas minimum</small></div><div class="card-body">
    @forelse($lowStock as $ingredient)<div class="d-flex justify-content-between align-items-center mb-3"><div><span class="fw-semibold d-block">{{ $ingredient->name }}</span><small class="text-muted">Batas {{ $ingredient->min_stock }} {{ $ingredient->unit }}</small></div><span class="badge bg-label-danger">{{ $ingredient->stock }} {{ $ingredient->unit }}</span></div>@empty<div class="text-center text-muted py-4"><i class="bx bx-check-circle fs-2 d-block text-success mb-2"></i>Stok bahan aman</div>@endforelse
    <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-primary w-100 mt-2">Catat restock</a>
  </div></div></div>
</div>
<div class="row g-4">
  <div class="col-xl-4"><div class="card h-100"><div class="card-header"><h5 class="mb-0">Menu terlaris hari ini</h5></div><div class="card-body">
    @forelse($topMenus as $index => $menu)<div class="d-flex align-items-center gap-3 mb-3"><span class="avatar"><span class="avatar-initial rounded bg-label-primary">{{ $index + 1 }}</span></span><div class="flex-grow-1"><span class="fw-semibold d-block">{{ $menu->name }}</span><small class="text-muted">{{ $menu->quantity }} porsi terjual</small></div></div>@empty<p class="text-muted mb-0">Belum ada menu terjual hari ini.</p>@endforelse
  </div></div></div>
  <div class="col-xl-8"><div class="card h-100"><div class="card-header"><h5 class="mb-0">Data sistem</h5></div><div class="card-body"><div class="row g-3">
    @foreach([['Kategori',$categoryCount,'categories','bx-category'],['Menu',$menuCount,'menus','bx-food-menu'],['Bahan baku',$ingredientCount,'ingredients','bx-package'],['Supplier',$supplierCount,'suppliers','bx-truck'],['Meja QR',$tableCount,'tables','bx-qr-scan'],['Pengguna',$userCount,'users','bx-user']] as [$label,$count,$resource,$icon])
      <div class="col-6 col-md-4"><a class="mini-stat" href="{{ route('catalog.index',$resource) }}"><i class="bx {{ $icon }}"></i><span>{{ $label }}</span><strong>{{ $count }}</strong></a></div>
    @endforeach
  </div></div></div></div>
</div>
@endsection
