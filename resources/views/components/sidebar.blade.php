<div id="sidebar">
    <div class="sidebar-header">
        <h4>Manajemen Tugas</h4>
    </div>
    <ul class="components">
        <li>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Beranda</span>
            </a>
        </li>
        <li>
            <a href="{{ route('daftar-tugas') }}" class="{{ request()->routeIs('daftar-tugas') ? 'active' : '' }}">
                <i class="fas fa-tasks"></i>
                <span>Daftar Tugas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('jadwal-kuliah') }}" class="{{ request()->routeIs('jadwal-kuliah') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Jadwal Kuliah</span>
            </a>
        </li>
        <li>
            <a href="{{ route('kalender') }}" class="{{ request()->routeIs('kalender') ? 'active' : '' }}">
                <i class="fas fa-calendar"></i>
                <span>Kalender</span>
            </a>
        </li>
    </ul>
</div>
