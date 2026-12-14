<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo text-primary"><i class="bx bx-coffee fs-2"></i></span>
      <span class="app-brand-text demo menu-text fw-bold ms-2">KopiKita</span>
    </a>
    <a href="javascript:void(0)" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none"><i class="bx bx-chevron-left bx-sm"></i></a>
  </div>
  <div class="menu-inner-shadow"></div>
  <ul class="menu-inner py-1">
    @if(auth()->user()->role === 'admin')
      <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-home-circle"></i><div>Dashboard</div></a></li>
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Master Data</span></li>
      <li class="menu-item {{ request()->is('admin/master/categories') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'categories') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-category"></i><div>Kategori</div></a></li>
      <li class="menu-item {{ request()->is('admin/master/menus') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'menus') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-food-menu"></i><div>Menu</div></a></li>
      <li class="menu-item {{ request()->is('admin/master/recipes') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'recipes') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-book-content"></i><div>Resep Menu</div></a></li>
      <li class="menu-item {{ request()->is('admin/master/ingredients') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'ingredients') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-package"></i><div>Bahan Baku</div></a></li>
      <li class="menu-item {{ request()->is('admin/master/suppliers') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'suppliers') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-truck"></i><div>Supplier</div></a></li>
      <li class="menu-item {{ request()->is('admin/master/tables') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'tables') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-qr-scan"></i><div>Meja &amp; QR</div></a></li>
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Operasional</span></li>
      <li class="menu-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}"><a href="{{ route('purchases.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-transfer"></i><div>Restock Bahan</div></a></li>
      <li class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}"><a href="{{ route('reports.index') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-line-chart"></i><div>Laporan</div></a></li>
      <li class="menu-item {{ request()->is('admin/master/users') ? 'active' : '' }}"><a href="{{ route('catalog.index', 'users') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-user"></i><div>Pengguna &amp; Role</div></a></li>
    @elseif(auth()->user()->role === 'kasir')
      <li class="menu-item {{ request()->routeIs('cashier.orders') ? 'active' : '' }}"><a href="{{ route('cashier.orders') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-receipt"></i><div>Pesanan &amp; Pembayaran</div></a></li>
      <li class="menu-item {{ request()->routeIs('cashier.pos*') ? 'active' : '' }}"><a href="{{ route('cashier.pos') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-cart"></i><div>POS Manual</div></a></li>
    @else
      <li class="menu-item {{ request()->routeIs('kitchen.orders') ? 'active' : '' }}"><a href="{{ route('kitchen.orders') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-bowl-hot"></i><div>Antrean Dapur</div></a></li>
    @endif
  </ul>
</aside>
