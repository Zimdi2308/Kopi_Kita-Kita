@extends('layouts.app')

@section('title', 'POS Manual')

@section('content')
<div class="mb-4">
    <span class="text-muted text-uppercase small fw-semibold">Area kasir</span>
    <h4 class="mb-1 mt-1">POS Manual</h4>
    <p class="text-muted mb-0">Pilih menu dan jumlah, konfirmasi pembayaran tunai, lalu cetak struk.</p>
</div>

<form action="{{ route('cashier.pos.store') }}" method="POST">
    @csrf

    <section class="card mb-4" aria-labelledby="pos-order-details-title">
        <div class="card-header pb-0">
            <h5 class="card-title mb-1" id="pos-order-details-title">Informasi pesanan</h5>
            <p class="text-muted mb-0">Meja dan nama pelanggan bersifat opsional.</p>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label for="pos-table" class="form-label">Meja</label>
                    <select id="pos-table" name="table_id" class="form-select">
                        <option value="">Walk-in / Bawa pulang</option>
                        @foreach ($tables as $table)
                            <option value="{{ $table->id }}" @selected(old('table_id') == $table->id)>
                                Meja {{ $table->table_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label for="pos-customer-name" class="form-label">Nama pelanggan</label>
                    <input
                        id="pos-customer-name"
                        name="customer_name"
                        class="form-control"
                        value="{{ old('customer_name') }}"
                        placeholder="Contoh: Budi"
                        maxlength="100"
                    >
                </div>
            </div>
        </div>
    </section>

    <div class="row g-3 mb-4">
        @forelse ($menus as $index => $menu)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div class="min-w-0">
                                <span class="badge bg-label-primary mb-2">{{ $menu->category->name }}</span>
                                <h5 class="mb-1">{{ $menu->name }}</h5>
                                <div class="fw-semibold text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="form-check form-switch flex-shrink-0">
                                <input
                                    class="form-check-input pos-menu-toggle"
                                    type="checkbox"
                                    data-index="{{ $index }}"
                                    id="menu-{{ $menu->id }}"
                                    aria-label="Pilih {{ $menu->name }}"
                                >
                            </div>
                        </div>

                        <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $menu->id }}" disabled>
                        <div class="row g-2 mt-auto">
                            <div class="col-4">
                                <label for="menu-qty-{{ $menu->id }}" class="form-label small">Jumlah</label>
                                <input
                                    id="menu-qty-{{ $menu->id }}"
                                    class="form-control pos-menu-field"
                                    type="number"
                                    min="1"
                                    max="30"
                                    name="items[{{ $index }}][qty]"
                                    value="{{ old("items.$index.qty", 1) }}"
                                    disabled
                                >
                            </div>
                            <div class="col-8">
                                <label for="menu-note-{{ $menu->id }}" class="form-label small">Catatan</label>
                                <input
                                    id="menu-note-{{ $menu->id }}"
                                    class="form-control pos-menu-field"
                                    name="items[{{ $index }}][note]"
                                    value="{{ old("items.$index.note") }}"
                                    placeholder="Opsional"
                                    disabled
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning mb-0">Belum ada menu tersedia. Minta admin mengisi master menu.</div>
            </div>
        @endforelse
    </div>

    @if ($menus->isNotEmpty())
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary btn-lg">
                <i class="bx bx-check-circle me-1"></i>Bayar tunai &amp; simpan order
            </button>
        </div>
    @endif
</form>

@push('page-js')
<script>
    document.querySelectorAll('.pos-menu-toggle').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            const card = this.closest('.card');
            card.querySelectorAll('.pos-menu-field, input[type="hidden"]').forEach(function (input) {
                input.disabled = !toggle.checked;
            });
        });
    });
</script>
@endpush
@endsection
