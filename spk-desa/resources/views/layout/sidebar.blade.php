<nav id="sidebar" class="sidebar-wrapper">

    <!-- Sidebar brand start -->
    <div class="sidebar-brand">
        <!-- Logo link menyesuaikan dashboard masing-masing -->
        <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('verifikator.dashboard') }}" class="logo">
            <img src="{{ asset('assetdashboard/img/spkLogo.png') }}" alt="Dashboard Logo" />
        </a>
    </div>

    <div class="sidebar-content">
        <div class="sidebar-menu">
            <ul>
                <li class="header-menu">Menu</li>

                <!-- MENU: DASHBOARD (Dinamis berdasarkan Role) -->
                <li class="{{ request()->is('admin/dashboard') || request()->is('verifikator/dashboard') ? 'active' : '' }}">
                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="icon-devices_other"></i>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('verifikator.dashboard') }}">
                            <i class="icon-devices_other"></i>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    @endif
                </li>

                <!-- MENU: DATA PENGGUNA (Hanya Admin) -->
                @if(Auth::user()->role == 'admin')
                <li class="{{ request()->is('users*') ? 'active' : '' }}">
                    <a href="/users">
                        <i class="icon-user1"></i>
                        <span class="menu-text">Data Pengguna</span>
                    </a>
                </li>

                <li class="{{ request()->is('kriteria*') ? 'active' : '' }}">
                    <a href="/kriteria">
                        <i class="icon-bar-chart"></i>
                        <span class="menu-text">Data Kriteria</span>
                    </a>
                </li>
                @endif

                <!-- MENU: DATA WARGA (Admin & Verifikator) -->
                <li class="{{ request()->is('warga*') ? 'active' : '' }}">
                    <a href="/warga">
                        <i class="icon-server"></i>
                        <span class="menu-text">Data Warga</span>
                    </a>
                </li>

                <!-- MENU: VERIFIKASI (Admin & Verifikator) -->
                <li class="{{ request()->is('verifikasi*') ? 'active' : '' }}">
                    <a href="/verifikasi">
                        <i class="icon-verified_user"></i>
                        <span class="menu-text">Verifikasi Dokumen</span>
                    </a>
                </li>

                <!-- MENU: PROSES (Hanya Admin) -->
                @if(Auth::user()->role == 'admin')
                <li class="{{ request()->is('perbandingan*') ? 'active' : '' }}">
                    <a href="/perbandingan">
                        <i class="icon-edit1"></i>
                        <span class="menu-text">Proses Perbandingan</span>
                    </a>
                </li>
                @endif

                <!-- MENU: PERANKINGAN (Admin & Verifikator) -->
                <li class="{{ request()->is('perangkingan*') ? 'active' : '' }}">
                    <a href="/perangkingan">
                        <i class="icon-add-to-list"></i>
                        <span class="menu-text">Perankingan</span>
                    </a>
                </li>

                <!-- MENU: RIWAYAT (Hanya Admin) -->
                @if(Auth::user()->role == 'admin')
                <li class="{{ request()->is('riwayat*') ? 'active' : '' }}">
                    <a href="/riwayat">
                        <i class="icon-cloud_download"></i>
                        <span class="menu-text">Riwayat Seleksi</span>
                    </a>
                </li>
                @endif

            </ul>
        </div>
    </div>
</nav>
