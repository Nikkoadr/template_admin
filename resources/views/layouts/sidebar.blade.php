<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <img class="img-profile rounded-circle" src="{{ asset('assets/img/about.png') }}" width="60" height="60">
        </div>
        <div class="sidebar-brand-text mx-3">Admin</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Nav Item - Users -->
    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Users</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Menu</div>

    <!-- Nav Item - Pages Collapse -->
    @php
        $isPagesActive = request()->is('login') || request()->is('register') || request()->is('password/reset') || request()->is('404') || request()->is('blank');
    @endphp
    <li class="nav-item {{ $isPagesActive ? 'active' : '' }}">
        <a class="nav-link {{ $isPagesActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="{{ $isPagesActive ? 'true' : 'false' }}" aria-controls="collapsePages">
            <i class="fas fa-fw fa-folder"></i>
            <span>Pages</span>
        </a>
        <div id="collapsePages" class="collapse {{ $isPagesActive ? 'show' : '' }}" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Authentication</h6>
                <a class="collapse-item {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                <a class="collapse-item {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                <a class="collapse-item {{ request()->routeIs('password.request') ? 'active' : '' }}" href="{{ route('password.request') }}">Forgot Password</a>
                <div class="collapse-divider"></div>
                <h6 class="collapse-header">Other</h6>
                <a class="collapse-item {{ request()->is('blank') ? 'active' : '' }}" href="{{ url('blank') }}">Blank Page</a>
                <a class="collapse-item {{ request()->is('404') ? 'active' : '' }}" href="{{ url('404') }}">404 Page</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>