<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#F4EBDD">
  <title>@yield('title', 'POS Toko Material A')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  <svg class="sprite" aria-hidden="true" focusable="false"><symbol id="i-arrow" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5l5.5 5.5-5.5 5.5"/></symbol><symbol id="i-arrow-ne" viewBox="0 0 20 20"><path d="M5.5 14.5l9-9M7.5 5.5h7v7"/></symbol><symbol id="i-search" viewBox="0 0 20 20"><circle cx="8.5" cy="8.5" r="5"/><path d="M12.5 12.5l4 4"/></symbol><symbol id="i-plus" viewBox="0 0 20 20"><path d="M10 4v12M4 10h12"/></symbol><symbol id="i-minus" viewBox="0 0 20 20"><path d="M4 10h12"/></symbol><symbol id="i-x" viewBox="0 0 20 20"><path d="M5 5l10 10M15 5L5 15"/></symbol><symbol id="i-check" viewBox="0 0 20 20"><path d="M4 10.5l4 4 8-9"/></symbol><symbol id="i-alert" viewBox="0 0 20 20"><path d="M10 3.5l7.5 13h-15z"/><path d="M10 8.5v3.5M10 14.5v.01"/></symbol><symbol id="i-cart" viewBox="0 0 20 20"><path d="M2.5 3.5h2l2 9h9l1.5-6.5H5.5"/><circle cx="8" cy="16" r="1.2"/><circle cx="15" cy="16" r="1.2"/></symbol><symbol id="i-print" viewBox="0 0 20 20"><path d="M5.5 7V3.5h9V7M5.5 14h-2V8h13v6h-2M5.5 11.5h9v5h-9z"/></symbol><symbol id="i-edit" viewBox="0 0 20 20"><path d="M13.5 3.5l3 3L7 16H4v-3z"/></symbol><symbol id="i-calendar" viewBox="0 0 20 20"><rect x="3" y="4.5" width="14" height="12" rx="2"/><path d="M3 8.5h14M7 2.5v4M13 2.5v4"/></symbol><symbol id="i-menu" viewBox="0 0 20 20"><path d="M3 7h14M3 13h14"/></symbol><symbol id="i-logout" viewBox="0 0 20 20"><path d="M8 4H4.5v12H8M12 6.5l3.5 3.5-3.5 3.5M15.5 10H7"/></symbol></svg>
  <a class="skip" href="#main">Lewati ke konten</a>
  <!-- Overlay (mobile only) -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

  <div class="app-container">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div>
          <a href="{{ route('dashboard') }}" class="sidebar-brand">Toko Material A</a>
          <div class="sidebar-subbrand">Sistem POS & Inventory</div>
        </div>
      </div>

      <nav aria-label="Menu utama"><ul class="sidebar-menu">
        @can('dashboard.view')
        <li>
          <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
          </a>
        </li>
        @endcan

        <!-- TRANSAKSI POS -->
        @if(auth()->user()->can('order.create') || auth()->user()->can('order.view'))
        <li>
          <a href="{{ route('orders.index') }}" aria-current="{{ request()->routeIs('orders.*') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            Transaksi Penjualan
          </a>
        </li>
        @endif

        <!-- STOK & GUDANG -->
        @if(auth()->user()->can('item.view') || auth()->user()->can('stock.view') || auth()->user()->can('stock.history'))
        @if(auth()->user()->can('item.view') || auth()->user()->can('stock.view'))
        <li>
          <a href="{{ route('items.index') }}" aria-current="{{ request()->routeIs('items.*') || request()->routeIs('stocks.index') || request()->routeIs('stocks.add') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('items.*') || request()->routeIs('stocks.index') || request()->routeIs('stocks.add') ? 'active' : '' }}">
            Kelola Barang & Stok
          </a>
        </li>
        @endif
        @can('stock.history')
        <li>
          <a href="{{ route('stocks.movements') }}" aria-current="{{ request()->routeIs('stocks.movements') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('stocks.movements') ? 'active' : '' }}">
            Riwayat Mutasi Stok
          </a>
        </li>
        @endcan
        @endif

        <!-- MASTER DATA -->
        @if(auth()->user()->can('user.view') || auth()->user()->can('role.view') || auth()->user()->can('uom.view') || auth()->user()->can('payment_method.view'))

        @can('uom.view')
        <li>
          <a href="{{ route('uoms.index') }}" aria-current="{{ request()->routeIs('uoms.*') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('uoms.*') ? 'active' : '' }}">
            Kelola UoM
          </a>
        </li>
        @endcan

        @can('payment_method.view')
        <li>
          <a href="{{ route('payment-methods.index') }}" aria-current="{{ request()->routeIs('payment-methods.*') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('payment-methods.*') ? 'active' : '' }}">
            Kelola Metode Pembayaran
          </a>
        </li>
        @endcan

        @can('user.view')
        <li>
          <a href="{{ route('users.index') }}" aria-current="{{ request()->routeIs('users.*') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            Kelola User
          </a>
        </li>
        @endcan

        @can('role.view')
        <li>
          <a href="{{ route('roles.index') }}" aria-current="{{ request()->routeIs('roles.*') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
            Kelola Role
          </a>
        </li>
        @endcan
        @endif

        <!-- LAPORAN / REPORT -->
        @if(auth()->user()->can('report.sales') || auth()->user()->can('report.stock'))
        @can('report.sales')
        <li>
          <a href="{{ route('reports.sales') }}" aria-current="{{ request()->routeIs('reports.sales') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
            Laporan Penjualan
          </a>
        </li>
        @endcan
        @can('report.stock')
        <li>
          <a href="{{ route('reports.stock') }}" aria-current="{{ request()->routeIs('reports.stock') ? 'page' : 'false' }}" class="sidebar-link {{ request()->routeIs('reports.stock') ? 'active' : '' }}">
            Laporan Stok Barang
          </a>
        </li>
        @endcan
        @endif
      </ul></nav>

      <!-- User Info & Logout -->
      <div class="sidebar-user">
        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
        <div class="sidebar-user-role"><span class="sr-only">Role: </span>{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</div>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
          @csrf
          <button type="submit" class="btn btn-ghost-dark btn-block"><svg class="ico" aria-hidden="true"><use href="#i-logout"/></svg>Keluar</button>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
      <header class="topbar">
        <button type="button" class="burger-btn" id="burgerBtn" onclick="toggleSidebar()" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">
          <svg class="ico" aria-hidden="true"><use href="#i-menu"/></svg>
        </button>
        <h1 class="topbar-title">@yield('page-header', 'Dashboard')</h1>
        <div class="topbar-actions">
          <span class="chip"><svg class="ico" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="{{ now()->format('Y-m-d') }}">{{ now()->translatedFormat('d F Y') }}</time></span>
        </div>
      </header>

      <main class="content-area" id="main" tabindex="-1">
        <!-- Flash Alerts -->
        @if(session('success'))
          <div class="alert alert-success no-print" role="status"><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg>
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger no-print" role="alert"><svg class="ico" aria-hidden="true"><use href="#i-alert"/></svg>
            {{ session('error') }}
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger no-print" role="alert"><svg class="ico" aria-hidden="true"><use href="#i-alert"/></svg><div>
            <strong  class="view-style-239f6f476">Terjadi kesalahan:</strong>
            <ul  class="view-style-814fd8e15">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div></div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  @stack('scripts')

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      if (sidebar.classList.contains('sidebar-open')) return closeSidebar();
      sidebar.classList.add('sidebar-open'); overlay.classList.add('active');
      const burger = document.getElementById('burgerBtn'); burger.setAttribute('aria-expanded', 'true'); burger.setAttribute('aria-label', 'Tutup menu');
      sidebar.querySelector('.sidebar-link')?.focus();
    }
    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('sidebar-open');
      document.getElementById('sidebarOverlay').classList.remove('active');
      const burger = document.getElementById('burgerBtn'); burger.setAttribute('aria-expanded', 'false'); burger.setAttribute('aria-label', 'Buka menu');
      if (document.activeElement && document.getElementById('sidebar').contains(document.activeElement)) burger.focus();
    }
    // Tutup sidebar otomatis saat klik link di mobile
    document.querySelectorAll('.sidebar-link').forEach(link => {
      link.addEventListener('click', function() {
        if (window.innerWidth <= 1023) closeSidebar();
      });
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
    window.addEventListener('resize', () => { if (window.innerWidth >= 1024) closeSidebar(); });
    let modalOpener = null;
    function openModal(id) {
      const modal = document.getElementById(id); if (!modal) return;
      modalOpener = document.activeElement; modal.classList.add('is-open');
      modal.style.display = 'flex';
      const dialog = modal.querySelector('[role="dialog"]');
      const title = dialog?.querySelector('h2,h3');
      if (title) { title.id = `title-${id}`; dialog.setAttribute('aria-labelledby', title.id); }
      dialog?.querySelector('input:not([type="hidden"]),select,textarea,button')?.focus();
    }
    function closeModal(id) {
      const modal = document.getElementById(id); if (!modal) return;
      modal.classList.remove('is-open'); modal.style.display = 'none';
      modalOpener?.focus(); modalOpener = null;
    }
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape') { const modal = document.querySelector('.modal.is-open'); if (modal) closeModal(modal.id); }
    });
    document.querySelectorAll('.modal').forEach(modal => modal.addEventListener('click', event => {
      if (event.target === modal) closeModal(modal.id);
    }));
  </script>
</body>
</html>
