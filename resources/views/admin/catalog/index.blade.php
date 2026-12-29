@extends('layouts.app')
@section('title', $config['title'])
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4"><div><span class="text-muted text-uppercase small fw-semibold">Master data</span><h4 class="mb-0 mt-1">{{ $config['title'] }}</h4></div><span class="badge bg-label-primary">{{ $items->total() }} data</span></div>
<div class="row g-4">
  <div class="col-xl-4"><div class="card"><div class="card-header"><h5 class="mb-0">Tambah {{ $config['title'] }}</h5></div><div class="card-body">
    <form method="POST" action="{{ route('catalog.store', $resource) }}">@csrf
      @include('admin.catalog.fields', ['formData' => null, 'formId' => 'create'])
      <button class="btn btn-primary w-100"><i class="bx bx-plus me-1"></i>Simpan data</button>
    </form>
  </div></div>
  @if($resource === 'tables')<div class="alert alert-info mt-3 mb-0"><i class="bx bx-info-circle me-1"></i>QR meja mengarah langsung ke menu pelanggan tanpa login.</div>@endif
  @if($resource === 'recipes')<div class="alert alert-warning mt-3 mb-0"><i class="bx bx-bulb me-1"></i>Resep dipakai untuk menghitung potongan bahan saat pembayaran berhasil.</div>@endif
  @if($resource === 'ingredients')<div class="alert alert-warning mt-3 mb-0"><i class="bx bx-package me-1"></i>Catat pembelian lewat menu Restock agar stok dan riwayat supplier tetap sinkron.</div>@endif
  </div>
  <div class="col-xl-8"><div class="card">
  @if($resource === 'suppliers')
    <div class="card-header">
      <form method="GET" action="{{ route('catalog.index', $resource) }}" class="d-flex gap-2">
        <input type="search" name="search" class="form-control" value="{{ $search }}" placeholder="Cari supplier atau kontak" aria-label="Cari supplier">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        @if($search !== '')<a class="btn btn-outline-secondary" href="{{ route('catalog.index', $resource) }}">Reset</a>@endif
      </form>
    </div>
  @endif
  <div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr>@foreach($config['columns'] as $column)<th>{{ $column['label'] }}</th>@endforeach<th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        @foreach($config['columns'] as $column)
          @php($value = data_get($item, $column['key']))
          <td>
            @if(($column['format'] ?? '') === 'supplier')
              <strong class="d-block">{{ $value }}</strong><span class="small text-muted">{{ $item->contact_person ?: 'Kontak belum diisi' }}</span>
            @elseif(($column['format'] ?? '') === 'supplier_contact')
              <span class="d-block">{{ $value ?: '—' }}</span><span class="small text-muted">{{ $item->email ?: 'Email belum diisi' }}</span>
            @elseif(($column['format'] ?? '') === 'count')<span class="badge bg-label-primary">{{ $value }}</span>
            @elseif(($column['format'] ?? '') === 'money')<strong>Rp {{ number_format((float)$value,0,',','.') }}</strong>
            @elseif(($column['format'] ?? '') === 'availability')<span class="badge bg-label-{{ $value ? 'success' : 'secondary' }}">{{ $value ? 'Tersedia' : 'Disembunyikan' }}</span>
            @elseif(($column['format'] ?? '') === 'stock')<span class="badge bg-label-{{ (float)$value <= (float)$item->min_stock ? 'danger' : 'success' }}">{{ (float)$value <= (float)$item->min_stock ? 'Perlu restock' : 'Aman' }}</span>
            @elseif($resource === 'tables' && $column['key'] === 'qr_token')
              <span class="font-monospace small d-block">{{ $value }}</span><a class="small" href="{{ route('customer.menu',$item->qr_token) }}" target="_blank">Buka menu</a>
              <div class="pos-table-qr mt-2"><div class="qr-label" data-url="{{ route('customer.menu',$item->qr_token) }}"></div></div>
            @else{{ $value ?: '—' }}@endif
          </td>
        @endforeach
        <td class="text-end text-nowrap">
          <details class="d-inline-block text-start"><summary class="btn btn-sm btn-outline-primary">Edit</summary><div class="edit-panel shadow">
            <form method="POST" action="{{ route('catalog.update',[$resource,$item->id]) }}">@csrf @method('PUT')
              @include('admin.catalog.fields', ['formData' => $item, 'formId' => 'edit-'.$item->id])
              <button class="btn btn-primary btn-sm w-100">Simpan perubahan</button>
            </form>
          </div></details>
          <form class="d-inline" method="POST" action="{{ route('catalog.destroy',[$resource,$item->id]) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i></button></form>
        </td>
      </tr>
    @empty<tr><td colspan="{{ count($config['columns']) + 1 }}" class="text-center py-5 text-muted">Belum ada data. Tambahkan data pertama menggunakan formulir di samping.</td></tr>@endforelse
    </tbody>
  </table></div><div class="card-body">{{ $items->links() }}</div></div></div>
</div>
@if($resource === 'tables')
  <div class="d-flex justify-content-end mt-3"><button onclick="window.print()" class="btn btn-outline-secondary"><i class="bx bx-printer me-1"></i>Cetak QR meja</button></div>
  @push('page-js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>document.querySelectorAll('.qr-label').forEach(function(el){if(window.QRCode){new QRCode(el,{text:el.dataset.url,width:112,height:112});}});</script>
  @endpush
@endif
@endsection
