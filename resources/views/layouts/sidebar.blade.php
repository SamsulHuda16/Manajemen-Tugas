<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="sidebar-brand-text mx-3">M-TUGAS</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ $menuDashboard ?? '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    @if (auth()->user()->jabatan === 'Admin')
        <!-- Heading Admin -->
        <div class="sidebar-heading">
            MENU UTAMA (ADMIN)
        </div>

        <li class="nav-item {{ $menuAdminUser ?? '' }}">
            <a class="nav-link" href="{{ route('user') }}">
                <i class="fas fa-users"></i>
                <span>Data User</span>
            </a>
        </li>

        <li class="nav-item {{ $menuAdminTugas ?? '' }}">
            <a class="nav-link" href="{{ route('tugas') }}">
                <i class="fas fa-tasks"></i>
                <span>Daftar Tugas</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('tugasKanban') }}">
                <i class="fas fa-columns"></i>
                <span>Kanban Board</span>
            </a>
        </li>
    @else
        <!-- Heading Karyawan -->
        <div class="sidebar-heading">
            MENU KARYAWAN
        </div>

        <li class="nav-item {{ $menuAdminTugas ?? '' }}">
            <a class="nav-link" href="{{ route('tugas') }}">
                <i class="fas fa-tasks"></i>
                <span>Tugas Saya</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('tugasKanban') }}">
                <i class="fas fa-columns"></i>
                <span>Papan Tugas (Kanban)</span>
            </a>
        </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->