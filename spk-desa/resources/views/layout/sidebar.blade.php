<nav id="sidebar" class="sidebar-wrapper">

    <!-- Sidebar brand start  -->
    <div class="sidebar-brand">
        <a href="dashboard.html" class="logo">
            <img src="{{ asset('assetdashboard/img/spkLogo.png') }}" alt="Dashboard Logo" />
        </a>
    </div>
    <!-- Sidebar brand end  -->

    <!-- Sidebar content start -->
    <div class="sidebar-content">
        <!-- Sidebar menu start -->
        <div class="sidebar-menu">
            <ul>
                <li class="header-menu">Menu</li>

                <li class="active">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="icon-devices_other"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="/users">
                        <i class="icon-user1"></i>
                        <span class="menu-text">Data Pengguna</span>
                    </a>
                </li>

                <li>
                    <a href="/kriteria">
                        <i class="icon-bar-chart"></i>
                        <span class="menu-text">Data Kriteria</span>
                    </a>
                </li>

                <li>
                    <a href="/warga">
                        <i class="icon-server"></i>
                        <span class="menu-text">Data Warga</span>
                    </a>
                </li>

                 <li>
                    <a href="/verifikasi">
                        <i class="icon-verified_user"></i>
                        <span class="menu-text">Verifikasi Dokumen</span>
                    </a>
                </li>

                 <li>
                    <a href="/perbandingan">
                        <i class="icon-edit1"></i>
                        <span class="menu-text">Proses Perbandingan</span>
                    </a>
                </li>

                 <li>
                    <a href="/perangkingan">
                        <i class="icon-add-to-list"></i>
                        <span class="menu-text">Perankingan</span>
                    </a>
                </li>

                <li>
                    <a href="/riwayat">
                        <i class="icon-cloud_download"></i>
                        <span class="menu-text">Riwayat Seleksi</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar menu end -->
    </div>
    <!-- Sidebar content end -->

</nav>
