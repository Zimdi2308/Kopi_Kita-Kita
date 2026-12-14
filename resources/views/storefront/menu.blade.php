@extends('layouts.storefront')
@section('title', 'Menu Meja '.$table->table_number)
@section('content')
<header class="pos-store-header"><div class="container-xxl py-3 d-flex align-items-center justify-content-between gap-3"><a href="{{ route('customer.menu',$table->qr_token) }}" class="text-decoration-none d-flex align-items-center gap-2"><span class="app-brand-logo"><i class="bx bx-coffee fs-2"></i></span><span><strong class="text-dark d-block">KopiKita Cafe</strong><small class="text-muted">Menu Meja {{ $table->table_number }}</small></span></a><a class="btn btn-primary" href="{{ route('customer.cart',$table->qr_token) }}"><i class="bx bx-shopping-bag me-1"></i>Keranjang <span class="badge bg-white text-primary ms-1">{{ $cartCount }}</span></a></div></header>
<main class="container-xxl py-4">
  <div class="row align-items-end mb-4"><div class="col-lg-8"><span class="badge bg-label-success mb-2">Pesan dari meja Anda</span><h2 class="mb-2">Ada yang bisa kami siapkan?</h2><p class="text-muted mb-0">Pilih menu, tambahkan catatan, lalu checkout dari ponsel Anda.</p></div><div class="col-lg-4 text-lg-end mt-3 mt-lg-0"><a href="{{ route('login') }}" class="small text-muted">Panel staf</a></div></div>
  @forelse($categories as $category)
    @if($category->menus->isNotEmpty())
      <section class="mb-5"><div class="d-flex justify-content-between align-items-center mb-3"><div><h4 class="mb-1">{{ $category->name }}</h4><small class="text-muted">{{ $category->menus->count() }} pilihan</small></div></div>
        <div class="row g-3">
          @foreach($category->menus as $menu)
            <div class="col-sm-6 col-lg-4 col-xxl-3"><div class="card h-100">
              @if($menu->image)<img class="pos-food-img card-img-top" src="{{ $menu->image }}" alt="{{ $menu->name }}" loading="lazy">@else<div class="pos-food-placeholder"><i class="bx bx-coffee"></i></div>@endif
              <div class="card-body d-flex flex-column"><h5 class="card-title mb-1">{{ $menu->name }}</h5><p class="text-muted small flex-grow-1">{{ $menu->description }}</p>
                <div class="d-flex justify-content-between align-items-center"><strong class="text-success">Rp {{ number_format($menu->price,0,',','.') }}</strong>
                  <form action="{{ route('customer.cart.add',$table->qr_token) }}" method="POST" class="d-flex gap-2 align-items-center">@csrf<input type="hidden" name="menu_id" value="{{ $menu->id }}"><input type="number" min="1" max="30" name="qty" value="1" class="form-control form-control-sm" style="width:64px"><button class="btn btn-sm btn-success"><i class="bx bx-plus"></i> Tambah</button></form>
                </div>
              </div>
            </div></div>
          @endforeach
        </div>
      </section>
    @endif
  @empty<div class="card"><div class="card-body text-center py-5"><h5>Menu sedang disiapkan</h5><p class="text-muted">Silakan kembali beberapa saat lagi.</p></div></div>@endforelse
  <div class="pos-cart-bar d-flex justify-content-end"><a href="{{ route('customer.cart',$table->qr_token) }}" class="btn btn-lg btn-success shadow"><i class="bx bx-basket me-1"></i>Lihat keranjang <span class="badge bg-white text-success ms-1">{{ $cartCount }}</span></a></div>
</main>
@endsection
