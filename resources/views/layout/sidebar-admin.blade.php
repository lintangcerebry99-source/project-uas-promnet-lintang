<!-- ==========================================
START: Sidebar Component
========================================== -->
<div class="sidebar-wrapper" id="sidebar">
  <!-- Brand Logo / Identity -->
  <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
    <i class="bi bi-cup-hot-fill"></i>
    <span>Admin Cery Coffee</span>
  </a>

  <!-- Navigation Menu -->
  <div class="flex-grow-1 overflow-y-auto">
    <!-- Group: Menu -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Menu</div>

      <!-- dashboard -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.dashboard') }}"
             class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
             id="menu-overview" title="Overview">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
          </a>
        </li>
      </ul>

      <!-- data menu -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.menu.index') }}"
             class="sidebar-menu-link {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}"
             id="menu-data-menu" title="Data Menu">
            <i class="bi bi-cup-straw"></i>
            <span>Data Menu</span>
          </a>
        </li>
      </ul>

      <!-- data kategori -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.kategori.index') }}"
             class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
             id="menu-kategori" title="Data Kategori">
            <i class="bi bi-tags"></i>
            <span>Data Kategori</span>
          </a>
        </li>
      </ul>
      <!-- data reservasi -->
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ route('admin.reservasi.index') }}"
             class="sidebar-menu-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}"
             id="menu-reservasi" title="Data Reservasi">
            <i class="bi bi-receipt"></i>
            <span>Data Reservasi</span>
          </a>
        </li>
      </ul>
    </div>
  </div>

  <!-- Sidebar Profile Card (Dynamic Footer) -->
  <div class="sidebar-profile">
    <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Administrator"
         class="sidebar-profile-img"
         onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
    <div class="sidebar-profile-info">
      <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
      <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
    </div>
  </div>
</div>
<!-- ==========================================
END: Sidebar Component
========================================== -->