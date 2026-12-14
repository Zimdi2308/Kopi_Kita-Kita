@extends('layouts.app')
@section('title', 'Restock Bahan')
@section('content')
<div class="mb-4"><span class="text-muted text-uppercase small fw-semibold">Inventaris</span><h4 class="mb-0 mt-1">Restock Bahan</h4><p class="text-muted mb-0">Setiap pembelian menambah stok bahan dan masuk ke riwayat supplier.</p></div>
<div class="row g-4">
  <div class="col-xl-5"><div class="card"><div class="card-header"><h5 class="mb-0">Catat pembelian bahan</h5></div><div class="card-body">
    @if($suppliers->isEmpty() || $ingredients->isEmpty())<div class="alert alert-warning">Tambahkan supplier dan bahan baku terlebih dahulu.</div>@endif
    <form method="POST" action="{{ route('purchases.store') }}" id="purchase-form">@csrf
      <div class="mb-3"><label class="form-label">Supplier</label><select name="supplier_id" class="form-select" required><option value="">Pilih supplier</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></div>
      <div class="mb-3"><label class="form-label">Tanggal pembelian</label><input type="date" name="purchase_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
      <div class="d-flex justify-content-between align-items-center mb-2"><label class="form-label mb-0">Rincian bahan</label><button type="button" class="btn btn-xs btn-outline-primary" id="add-purchase-item"><i class="bx bx-plus"></i> Tambah bahan</button></div>
      <div id="purchase-items"><div class="purchase-item border rounded p-3 mb-3">
        <div class="mb-2"><label class="form-label small">Bahan</label><select name="items[0][ingredient_id]" class="form-select" required><option value="">Pilih bahan</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>@endforeach</select></div>
        <div class="row g-2"><div class="col-6"><label class="form-label small">Jumlah</label><input name="items[0][qty]" type="number" min="0.001" step="0.001" class="form-control" placeholder="0" required></div><div class="col-6"><label class="form-label small">Harga beli / unit</label><input name="items[0][buy_price]" type="number" min="0" step="100" class="form-control" placeholder="Rp" required></div></div>
      </div></div>
      <template id="purchase-item-template"><div class="purchase-item border rounded p-3 mb-3"><div class="d-flex justify-content-between"><label class="form-label small">Bahan</label><button type="button" class="btn btn-xs btn-text text-danger remove-purchase-item"><i class="bx bx-x"></i></button></div><div class="mb-2"><select name="items[__INDEX__][ingredient_id]" class="form-select" required><option value="">Pilih bahan</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>@endforeach</select></div><div class="row g-2"><div class="col-6"><label class="form-label small">Jumlah</label><input name="items[__INDEX__][qty]" type="number" min="0.001" step="0.001" class="form-control" required></div><div class="col-6"><label class="form-label small">Harga beli / unit</label><input name="items[__INDEX__][buy_price]" type="number" min="0" step="100" class="form-control" required></div></div></div></template>
      <div class="mb-3"><label class="form-label">Catatan</label><textarea name="note" class="form-control" rows="2" placeholder="Nomor nota atau informasi tambahan"></textarea></div>
      <button class="btn btn-primary w-100" @disabled($suppliers->isEmpty() || $ingredients->isEmpty())><i class="bx bx-save me-1"></i>Simpan restock</button>
    </form>
  </div></div></div>
  <div class="col-xl-7"><div class="card"><div class="card-header"><h5 class="mb-0">Riwayat pembelian terbaru</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Tanggal</th><th>Supplier</th><th>Bahan</th><th>Dicatat oleh</th><th>Total</th></tr></thead><tbody>
    @forelse($purchases as $purchase)<tr><td>{{ $purchase->purchase_date->format('d M Y') }}</td><td>{{ $purchase->supplier->name }}</td><td><div class="small">@foreach($purchase->details as $detail)<div>{{ $detail->ingredient->name }} <span class="text-muted">+{{ $detail->qty }} {{ $detail->ingredient->unit }}</span></div>@endforeach</div></td><td>{{ $purchase->user?->name ?? '—' }}</td><td class="fw-semibold">Rp {{ number_format($purchase->total_amount,0,',','.') }}</td></tr>
    @empty<tr><td colspan="5" class="text-center py-5 text-muted">Belum ada pembelian bahan.</td></tr>@endforelse
  </tbody></table></div></div></div>
</div>
@push('page-js')
<script>
let purchaseItemIndex = 1;
document.getElementById('add-purchase-item')?.addEventListener('click', function () {
  const template = document.getElementById('purchase-item-template').innerHTML.replaceAll('__INDEX__', purchaseItemIndex++);
  const holder = document.createElement('div'); holder.innerHTML = template.trim();
  document.getElementById('purchase-items').appendChild(holder.firstElementChild);
});
document.getElementById('purchase-items')?.addEventListener('click', function (event) {
  if (event.target.closest('.remove-purchase-item')) event.target.closest('.purchase-item').remove();
});
</script>
@endpush
@endsection
