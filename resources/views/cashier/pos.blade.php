@extends('layouts.app')

@section('title', 'POS Manual')

@section('content')
@push('head')
<style>
    .pos-cart-panel { position: sticky; top: 1rem; }
    .pos-cart-items { max-height: min(34vh, 320px); overflow: auto; }
    .pos-menu-card.is-selected { border: 1px solid var(--bs-primary); }
    .pos-menu-select { display: flex; align-items: center; gap: .4rem; }
    .pos-menu-select .form-check { margin-bottom: 0; }
    @media (max-width: 991.98px) {
        .pos-cart-column { order: -1; }
        .pos-cart-panel { position: static; }
        .pos-cart-items { max-height: 120px; }
    }
</style>
@endpush

<div class="mb-4">
    <span class="text-muted text-uppercase small fw-semibold">Area kasir</span>
    <h4 class="mb-1 mt-1">POS Manual</h4>
    <p class="text-muted mb-0">Pilih menu dan jumlah, konfirmasi pembayaran tunai, lalu cetak struk.</p>
</div>

<form id="pos-order-form" action="{{ route('cashier.pos.store') }}" method="POST">
    @csrf

    <section class="card mb-4" aria-labelledby="pos-order-details-title">
        <div class="card-header">
            <h5 class="card-title mb-1" id="pos-order-details-title">Informasi pesanan</h5>
            <p class="text-muted mb-0">Meja dan nama pelanggan bersifat opsional.</p>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label for="pos-table" class="form-label">Meja</label>
                    <select id="pos-table" name="table_id" class="form-select">
                        <option value="">Walk-in / Take Home</option>
                        @foreach ($tables as $table)
                            <option value="{{ $table->id }}" @selected(old('table_id') == $table->id)>Meja {{ $table->table_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label for="pos-customer-name" class="form-label">Nama pelanggan</label>
                    <input id="pos-customer-name" name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Contoh: Budi" maxlength="100">
                </div>
            </div>
        </div>
    </section>

    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-8 pos-menu-column">
            <div class="row g-3">
                @forelse ($menus as $index => $menu)
                    <div class="col-12 col-md-6">
                        <div class="card h-100 pos-menu-card" data-menu-name="{{ $menu->name }}" data-menu-price="{{ $menu->price }}">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div class="min-w-0">
                                        <span class="badge bg-label-primary mb-2">{{ $menu->category->name }}</span>
                                        <h5 class="mb-1">{{ $menu->name }}</h5>
                                        <div class="fw-semibold text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="pos-menu-select flex-shrink-0">
                                        <label class="small text-muted" for="menu-{{ $menu->id }}">Pilih</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input pos-menu-toggle" type="checkbox" id="menu-{{ $menu->id }}" @checked(old("items.$index.menu_id") == $menu->id) aria-label="Pilih {{ $menu->name }}">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $menu->id }}" @disabled(old("items.$index.menu_id") != $menu->id)>
                                <div class="row g-2 mt-auto">
                                    <div class="col-4">
                                        <label for="menu-qty-{{ $menu->id }}" class="form-label small">Jumlah</label>
                                        <input id="menu-qty-{{ $menu->id }}" class="form-control pos-menu-field" type="number" min="1" max="30" name="items[{{ $index }}][qty]" value="{{ old("items.$index.qty", 1) }}" @disabled(old("items.$index.menu_id") != $menu->id)>
                                    </div>
                                    <div class="col-8">
                                        <label for="menu-note-{{ $menu->id }}" class="form-label small">Catatan</label>
                                        <input id="menu-note-{{ $menu->id }}" class="form-control pos-menu-field" name="items[{{ $index }}][note]" value="{{ old("items.$index.note") }}" placeholder="Opsional" @disabled(old("items.$index.menu_id") != $menu->id)>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-warning mb-0">Belum ada menu tersedia. Minta admin mengisi master menu.</div></div>
                @endforelse
            </div>
        </div>

        @if ($menus->isNotEmpty())
            <div class="col-12 col-lg-4 pos-cart-column">
                <section class="card pos-cart-panel" aria-labelledby="pos-cart-title">
                    <div class="card-header">
                        <div class="d-flex align-items-baseline gap-2">
                            <h5 id="pos-cart-title" class="mb-0">Keranjang</h5>
                            <span class="text-muted small"><span id="pos-cart-count">0</span> item</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @error('items')
                            <div class="alert alert-warning py-2" role="alert">{{ $message }}</div>
                        @enderror
                        <ul id="pos-cart-items" class="list-unstyled pos-cart-items mb-3 small text-muted" aria-live="polite">
                            <li id="pos-cart-empty">Pilih menu untuk mulai membuat pesanan.</li>
                        </ul>
                        <div class="d-flex justify-content-between align-items-end border-top pt-3 mb-3">
                            <div>
                                <span class="text-muted d-block">Total pesanan</span>
                                <small class="text-muted"><i class="bx bx-money me-1"></i>Pembayaran tunai di kasir</small>
                            </div>
                            <strong id="pos-cart-total" class="fs-5">Rp 0</strong>
                        </div>
                        <button id="pos-submit" type="submit" class="btn btn-primary w-100" disabled>
                            <i class="bx bx-check-circle me-1"></i>Bayar tunai &amp; simpan
                        </button>
                        <p class="small text-muted mt-2 mb-0">Pesanan langsung masuk ke antrean dapur setelah tersimpan.</p>
                    </div>
                </section>
            </div>
        @endif
    </div>
</form>

@push('page-js')
<script>
    const cartList = document.getElementById('pos-cart-items');
    if (cartList) {
        const cartEmpty = document.getElementById('pos-cart-empty');
        const cartCount = document.getElementById('pos-cart-count');
        const cartTotal = document.getElementById('pos-cart-total');
        const submitButton = document.getElementById('pos-submit');
        const currency = new Intl.NumberFormat('id-ID');

        function refreshCart() {
            let itemCount = 0;
            let total = 0;
            cartList.querySelectorAll('.pos-cart-line').forEach(function (line) { line.remove(); });

            document.querySelectorAll('.pos-menu-toggle:checked').forEach(function (toggle) {
                const card = toggle.closest('.pos-menu-card');
                const qtyInput = card.querySelector('input[name$="[qty]"]');
                const qty = Math.max(1, Math.min(30, Number(qtyInput.value) || 1));
                const lineTotal = (Number(card.dataset.menuPrice) || 0) * qty;
                itemCount += qty;
                total += lineTotal;

                const line = document.createElement('li');
                line.className = 'pos-cart-line d-flex justify-content-between gap-3';
                line.textContent = qty + ' × ' + card.dataset.menuName + ' — Rp ' + currency.format(lineTotal);
                cartList.appendChild(line);
            });

            cartEmpty.hidden = itemCount > 0;
            cartCount.textContent = currency.format(itemCount);
            cartTotal.textContent = 'Rp ' + currency.format(total);
            submitButton.disabled = itemCount === 0;
        }

        document.querySelectorAll('.pos-menu-toggle').forEach(function (toggle) {
            function syncMenuFields() {
                const card = this.closest('.pos-menu-card');
                const enabled = this.checked;
                card.classList.toggle('is-selected', enabled);
                card.querySelectorAll('.pos-menu-field, input[type="hidden"]').forEach(function (input) {
                    input.disabled = !enabled;
                });
                refreshCart();
            }

            toggle.addEventListener('change', syncMenuFields);
            toggle.closest('.pos-menu-card').querySelectorAll('.pos-menu-field').forEach(function (input) {
                input.addEventListener('input', refreshCart);
            });
            if (toggle.checked) syncMenuFields.call(toggle);
        });
        refreshCart();

        const orderForm = document.getElementById('pos-order-form');
        const submitLabel = submitButton.innerHTML;
        orderForm.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.textContent = 'Menyimpan pembayaran…';
        });
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                submitButton.innerHTML = submitLabel;
                refreshCart();
            }
        });
    }
</script>
@endpush
@endsection
