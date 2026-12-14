@extends('layouts.storefront')
@section('title', 'Keranjang Meja '.$table->table_number)
@section('content')
<header class="pos-store-header"><div class="container-xxl py-3 d-flex justify-content-between align-items-center"><a href="{{ route('customer.menu',$table->qr_token) }}" class="text-decoration-none text-dark"><i class="bx bx-left-arrow-alt me-1"></i>Kembali ke menu</a><strong>KopiKita · Meja {{ $table->table_number }}</strong></div></header>
<main class="container-xxl py-4"><div class="row justify-content-center"><div class="col-xl-9">
  <div class="mb-4"><span class="badge bg-label-primary mb-2">Ringkasan pesanan</span><h3 class="mb-1">Keranjang Anda</h3><p class="text-muted">Periksa jumlah dan catatan sebelum checkout.</p></div>
  @if(empty($cart))<div class="card"><div class="card-body text-center py-5"><i class="bx bx-basket fs-1 text-muted"></i><h5 class="mt-2">Keranjang masih kosong</h5><a href="{{ route('customer.menu',$table->qr_token) }}" class="btn btn-primary mt-2">Pilih menu</a></div></div>
  @else
    <div class="card mb-4"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Menu</th><th style="width:130px">Jumlah</th><th>Catatan</th><th class="text-end">Subtotal</th></tr></thead><tbody>
      @foreach($cart as $id => $item)@php($menu = $menus[$item['menu_id']])<tr><td><strong>{{ $menu->name }}</strong><div class="small text-muted">Rp {{ number_format($menu->price,0,',','.') }}</div></td><td><input class="form-control" type="number" name="items[{{ $id }}][qty]" value="{{ $item['qty'] }}" min="0" max="30" form="update-cart"></td><td><input class="form-control" type="text" name="items[{{ $id }}][note]" value="{{ $item['note'] ?? '' }}" placeholder="Contoh: less sugar" form="update-cart"></td><td class="text-end fw-semibold">Rp {{ number_format($menu->price*$item['qty'],0,',','.') }}</td></tr>@endforeach
    </tbody></table></div><div class="card-body d-flex justify-content-between align-items-center"><span class="text-muted">Ubah jumlah ke 0 untuk menghapus item</span><strong class="fs-5">Total Rp {{ number_format($total,0,',','.') }}</strong></div></div>
    <form id="update-cart" action="{{ route('customer.cart.update',$table->qr_token) }}" method="POST" class="mb-4">@csrf @method('PUT')<button class="btn btn-outline-primary"><i class="bx bx-refresh me-1"></i>Perbarui keranjang</button></form>
    <div class="card"><div class="card-header"><h5 class="mb-0">Checkout &amp; pembayaran</h5></div><div class="card-body"><form action="{{ route('customer.checkout',$table->qr_token) }}" method="POST">@csrf
      <div class="row g-3"><div class="col-md-6"><label class="form-label">Nama pemesan (opsional)</label><input name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Nama Anda"></div>
        <div class="col-md-6"><label class="form-label">Metode pembayaran</label><select class="form-select" name="payment_method" required><option value="midtrans">Payment Gateway Sandbox</option><option value="cash">Bayar tunai di kasir</option></select></div>
      </div><div class="d-flex justify-content-between align-items-center mt-4"><span class="text-muted">Total pesanan</span><strong class="fs-4">Rp {{ number_format($total,0,',','.') }}</strong></div><button class="btn btn-success btn-lg w-100 mt-3"><i class="bx bx-lock-alt me-1"></i>Checkout &amp; bayar</button>
    </form></div></div>
  @endif
</div></div></main>
@endsection
