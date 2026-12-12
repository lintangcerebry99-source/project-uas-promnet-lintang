<div class="sidebar-wrapper" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-cup-hot-fill"></i>
        <span>Cery Admin</span>
    </a>

    <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu Utama</div>
        <ul class="sidebar-menu-list">
            <li class="sidebar-menu-item">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ route('admin.data-menu') }}" class="sidebar-menu-link {{ request()->routeIs('admin.data-menu*') ? 'active' : '' }}">
                    <i class="bi bi-list-ul"></i>
                    <span>Data Menu</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-profile">
        <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Admin" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">Admin Cery</div>
            <div class="sidebar-profile-email">admin@cery.test</div>
        </div>
    </div>
</div>