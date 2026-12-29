@extends('layouts.app')
@section('title', 'Restock Bahan')
@section('content')
<div class="mb-4"><span class="text-muted text-uppercase small fw-semibold">Inventaris</span><h4 class="mb-0 mt-1">Restock Bahan</h4><p class="text-muted mb-0">Setiap pembelian menambah stok bahan dan masuk ke riwayat supplier.</p></div>
<div class="row g-4">
  <div class="col-xl-5"><div class="card"><div class="card-header"><h5 class="mb-0">Catat pembelian bahan</h5></div><div class="card-body">
    @if($ingredients->isEmpty())<div class="alert alert-warning">Tambahkan bahan baku terlebih dahulu.</div>@endif
    @if($suppliers->isEmpty())<div class="alert alert-warning">Daftarkan supplier terlebih dahulu.</div>@endif
    <form method="POST" action="{{ route('purchases.store') }}" id="purchase-form">@csrf
      <div class="mb-3">
        <label for="purchase-supplier" class="form-label">Supplier</label>
        <select id="purchase-supplier" name="supplier_id" class="form-select" required>
          <option value="">Pilih supplier</option>
          @foreach($suppliers as $supplier)
            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
          @endforeach
        </select>
        <a class="small d-inline-block mt-1" href="{{ route('catalog.index', 'suppliers') }}">Kelola supplier</a>
      </div>
      <div class="mb-3"><label class="form-label">Tanggal pembelian</label><input type="date" name="purchase_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
      <div class="d-flex justify-content-between align-items-center mb-2"><label class="form-label mb-0">Rincian bahan</label><button type="button" class="btn btn-xs btn-outline-primary" id="add-purchase-item"><i class="bx bx-plus"></i> Tambah bahan</button></div>
      <div id="purchase-items"><div class="purchase-item border rounded p-3 mb-3">
        <div class="mb-2"><label class="form-label small">Bahan</label><select name="items[0][ingredient_id]" class="form-select" required><option value="">Pilih bahan</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>@endforeach</select></div>
        <div class="row g-2"><div class="col-6"><label class="form-label small">Jumlah</label><input name="items[0][qty]" type="number" min="0.001" step="0.001" class="form-control" placeholder="0" required></div><div class="col-6"><label class="form-label small">Harga beli / unit</label><input name="items[0][buy_price]" type="number" min="0" step="100" class="form-control" placeholder="Rp" required></div></div>
      </div></div>
      <template id="purchase-item-template"><div class="purchase-item border rounded p-3 mb-3"><div class="d-flex justify-content-between"><label class="form-label small">Bahan</label><button type="button" class="btn btn-xs btn-text text-danger remove-purchase-item"><i class="bx bx-x"></i></button></div><div class="mb-2"><select name="items[__INDEX__][ingredient_id]" class="form-select" required><option value="">Pilih bahan</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>@endforeach</select></div><div class="row g-2"><div class="col-6"><label class="form-label small">Jumlah</label><input name="items[__INDEX__][qty]" type="number" min="0.001" step="0.001" class="form-control" required></div><div class="col-6"><label class="form-label small">Harga beli / unit</label><input name="items[__INDEX__][buy_price]" type="number" min="0" step="100" class="form-control" required></div></div></div></template>
      <div class="mb-3"><label class="form-label">Catatan</label><textarea name="note" class="form-control" rows="2" placeholder="Nomor nota atau informasi tambahan"></textarea></div>
      <button class="btn btn-primary w-100" @disabled($ingredients->isEmpty() || $suppliers->isEmpty())><i class="bx bx-save me-1"></i>Simpan restock</button>
    </form>
  </div></div></div>
  <div class="col-xl-7"><div class="card"><div class="card-header"><h5 class="mb-0">Riwayat pembelian terbaru</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Tanggal</th><th>Supplier</th><th>Bahan</th><th>Dicatat oleh</th><th>Total</th><th class="text-end">Aksi</th></tr></thead><tbody>
    @forelse($purchases as $purchase)<tr><td>{{ $purchase->purchase_date->format('d M Y') }}</td><td>{{ $purchase->supplier->name }}</td><td><div class="small">@foreach($purchase->details as $detail)<div>{{ $detail->ingredient->name }} <span class="text-muted">+{{ $detail->qty }} {{ $detail->ingredient->unit }}</span></div>@endforeach</div></td><td>{{ $purchase->user?->name ?? '—' }}</td><td class="fw-semibold">Rp {{ number_format($purchase->total_amount,0,',','.') }}</td><td class="text-end text-nowrap">
      <button type="button" class="btn btn-sm btn-outline-primary edit-purchase-btn" title="Edit pembelian" aria-label="Edit pembelian {{ $purchase->supplier->name }}"
        data-update-url="{{ route('purchases.update', $purchase) }}"
        data-supplier="{{ $purchase->supplier_id }}"
        data-date="{{ $purchase->purchase_date->format('Y-m-d') }}"
        data-note="{{ $purchase->note }}"
        data-items="{{ $purchase->details->map(fn ($detail) => ['ingredient_id' => $detail->ingredient_id, 'qty' => $detail->qty, 'buy_price' => $detail->buy_price])->values()->toJson() }}">
        <i class="bx bx-edit-alt"></i>
      </button>
      <form method="POST" action="{{ route('purchases.destroy', $purchase) }}" class="d-inline" onsubmit="return confirm('Hapus pembelian ini? Stok bahan juga akan dikurangi jika masih mencukupi.');">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus pembelian" aria-label="Hapus pembelian {{ $purchase->supplier->name }}"><i class="bx bx-trash"></i></button>
      </form>
    </td></tr>
    @empty<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada pembelian bahan.</td></tr>@endforelse
  </tbody></table></div></div></div>
</div>

<div class="modal fade" id="edit-purchase-modal" tabindex="-1" aria-labelledby="edit-purchase-title" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="POST" id="edit-purchase-form">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="edit-purchase-title">Edit pembelian</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="edit-purchase-supplier" class="form-label">Supplier</label>
              <select class="form-select" id="edit-purchase-supplier" name="supplier_id" required>
                <option value="">Pilih supplier</option>
                @foreach($suppliers as $supplier)
                  <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6"><label for="edit-purchase-date" class="form-label">Tanggal pembelian</label><input type="date" class="form-control" id="edit-purchase-date" name="purchase_date" required></div>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2"><label class="form-label mb-0">Rincian bahan</label><button type="button" class="btn btn-sm btn-outline-primary" id="add-edit-purchase-item"><i class="bx bx-plus"></i> Tambah bahan</button></div>
          <div id="edit-purchase-items"></div>
          <template id="edit-purchase-item-template">
            <div class="edit-purchase-item border rounded p-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2"><label class="form-label small mb-0">Bahan</label><button type="button" class="btn btn-sm btn-text text-danger remove-edit-purchase-item" aria-label="Hapus bahan"><i class="bx bx-x"></i></button></div>
              <select name="items[__INDEX__][ingredient_id]" class="form-select mb-2" required><option value="">Pilih bahan</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>@endforeach</select>
              <div class="row g-2"><div class="col-6"><label class="form-label small">Jumlah</label><input name="items[__INDEX__][qty]" type="number" min="0.001" step="0.001" class="form-control" placeholder="0" required></div><div class="col-6"><label class="form-label small">Harga beli / unit</label><input name="items[__INDEX__][buy_price]" type="number" min="0" step="100" class="form-control" placeholder="Rp" required></div></div>
            </div>
          </template>
          <div class="mt-3"><label for="edit-purchase-note" class="form-label">Catatan</label><textarea name="note" id="edit-purchase-note" class="form-control" rows="2" maxlength="1000"></textarea></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Simpan perubahan</button></div>
      </form>
    </div>
  </div>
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

let editPurchaseItemIndex = 0;
const editItemsHolder = document.getElementById('edit-purchase-items');
const editItemTemplate = document.getElementById('edit-purchase-item-template');

function addEditPurchaseItem(item = {}) {
  const html = editItemTemplate.innerHTML.replaceAll('__INDEX__', editPurchaseItemIndex++);
  const wrapper = document.createElement('div');
  wrapper.innerHTML = html.trim();
  const row = wrapper.firstElementChild;
  row.querySelector('select').value = item.ingredient_id ?? '';
  row.querySelector('[name$="[qty]"]').value = item.qty ?? '';
  row.querySelector('[name$="[buy_price]"]').value = item.buy_price ?? '';
  editItemsHolder.appendChild(row);
  updateEditPurchaseRemoveButtons();
}

function updateEditPurchaseRemoveButtons() {
  const rows = editItemsHolder.querySelectorAll('.edit-purchase-item');
  rows.forEach((row) => row.querySelector('.remove-edit-purchase-item').disabled = rows.length === 1);
}

document.querySelectorAll('.edit-purchase-btn').forEach((button) => {
  button.addEventListener('click', () => {
    const form = document.getElementById('edit-purchase-form');
    form.action = button.dataset.updateUrl;
    document.getElementById('edit-purchase-supplier').value = button.dataset.supplier;
    document.getElementById('edit-purchase-date').value = button.dataset.date;
    document.getElementById('edit-purchase-note').value = button.dataset.note || '';
    editItemsHolder.replaceChildren();
    editPurchaseItemIndex = 0;
    JSON.parse(button.dataset.items).forEach((item) => addEditPurchaseItem(item));
    bootstrap.Modal.getOrCreateInstance(document.getElementById('edit-purchase-modal')).show();
  });
});

document.getElementById('add-edit-purchase-item')?.addEventListener('click', () => addEditPurchaseItem());
editItemsHolder?.addEventListener('click', (event) => {
  const removeButton = event.target.closest('.remove-edit-purchase-item');
  if (!removeButton || editItemsHolder.querySelectorAll('.edit-purchase-item').length <= 1) return;
  removeButton.closest('.edit-purchase-item').remove();
  updateEditPurchaseRemoveButtons();
});
</script>
@endpush
@endsection
