@extends('layouts.app')
@section('title', 'POS Manual')
@section('content')
<div class="mb-4"><span class="text-muted text-uppercase small fw-semibold">Area kasir</span><h4 class="mb-0 mt-1">POS Manual</h4><p class="text-muted mb-0">Pilih menu dan jumlah, konfirmasi pembayaran tunai, lalu cetak struk.</p></div>
<form action="{{ route('cashier.pos.store') }}" method="POST">@csrf
  <div class="card mb-4"><div class="card-body row g-3 align-items-end"><div class="col-md-5"><label class="form-label">Meja (opsional untuk walk-in)</label><select name="table_id" class="form-select"><option value="">Walk-in / Bawa pulang</option>@foreach($tables as $table)<option value="{{ $table->id }}">Meja {{ $table->table_number }}</option>@endforeach</select></div><div class="col-md-7"><label class="form-label">Nama pelanggan (opsional)</label><input name="customer_name" class="form-control" placeholder="Nama pemesan"></div></div></div>
  <div class="row g-3 mb-4">
    @forelse($menus as $index => $menu)
      <div class="col-lg-4 col-md-6"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between gap-3 mb-3"><div><span class="badge bg-label-primary mb-2">{{ $menu->category->name }}</span><h5 class="mb-1">{{ $menu->name }}</h5><div class="fw-semibold text-primary">Rp {{ number_format($menu->price,0,',','.') }}</div></div><div class="form-check"><input class="form-check-input pos-menu-toggle" type="checkbox" data-index="{{ $index }}" id="menu-{{ $menu->id }}"></div></div>
        <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $menu->id }}" disabled>
        <div class="row g-2"><div class="col-4"><label class="form-label small">Jumlah</label><input class="form-control pos-menu-field" type="number" min="1" max="30" name="items[{{ $index }}][qty]" value="1" disabled></div><div class="col-8"><label class="form-label small">Catatan</label><input class="form-control pos-menu-field" name="items[{{ $index }}][note]" placeholder="Opsional" disabled></div></div>
      </div></div></div>
    @empty<div class="col-12"><div class="alert alert-warning">Belum ada menu tersedia. Minta admin mengisi master menu.</div></div>@endforelse
  </div>
  <div class="d-flex justify-content-end"><button class="btn btn-primary btn-lg"><i class="bx bx-check-circle me-1"></i>Bayar tunai &amp; simpan order</button></div>
</form>
@push('page-js')<script>document.querySelectorAll('.pos-menu-toggle').forEach(function(toggle){toggle.addEventListener('change',function(){const card=this.closest('.card');card.querySelectorAll('.pos-menu-field, input[type=hidden]').forEach(function(input){input.disabled=!toggle.checked;});});});</script>@endpush
@endsection
