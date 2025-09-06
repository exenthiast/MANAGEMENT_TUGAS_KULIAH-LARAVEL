<nav class="top-navbar">
    <button type="button" id="sidebarCollapse" class="btn btn-sidebar-toggle">
        <i class="fas fa-bars"></i>
    </button>
    <div class="user-dropdown">
        <div class="dropdown">
            <a class="dropdown-toggle d-flex align-items-center" href="#" role="button" id="userDropdown"
               data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle fa-lg me-2"></i>
                <span class="d-none d-sm-inline">{{ $nama_lengkap ?? 'User' }}</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="{{ route('profil') }}">Profil</a></li>
                <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
