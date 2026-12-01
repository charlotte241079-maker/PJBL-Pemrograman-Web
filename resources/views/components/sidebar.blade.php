
    <aside class="sidebar" id="sidebar">

        @php
            $user = auth()->user();
        @endphp

        {{-- BRAND --}}
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-shop"></i>
            </div>

            <div>
                <h5>UMKM<span>Hub.</span></h5>
                <small>Management System</small>
            </div>
        </div>

        @if ($user && $user->isAdmin())

            {{-- ADMIN --}}
            <div class="sidebar-label">MENU ADMIN</div>

            <nav class="nav-menu">

                <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard Admin</span>
                </a>

                <div class="sidebar-label mt-4">MANAJEMEN UMKM</div>

                <a href="{{ route('admin.pendaftaran.index') }}"
                class="nav-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Persetujuan Pendaftaran</span>
                </a>

                <a href="{{ route('admin.umkm.index') }}"
                class="nav-link {{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i>
                    <span>Data UMKM</span>
                </a>

                <div class="sidebar-label mt-4">PUSAT PEMANTAUAN</div>

                <a href="{{ route('admin.pembelian.index') }}"
                class="nav-link {{ request()->routeIs('admin.pembelian.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i>
                    <span>Pembelian</span>
                </a>

                <a href="{{ route('admin.pengeluaran.index') }}"
                class="nav-link {{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Pengeluaran</span>
                </a>

                <a href="{{ route('admin.visualisasi.index') }}"
                    class="nav-link {{ request()->routeIs('admin.visualisasi.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Visualisasi Data</span>
                </a>
                <a href="{{ route('admin.kategori-stok.index') }}"
                    class="nav-link {{ request()->routeIs('admin.kategori-stok.*') ? 'active' : '' }}">
                    <i class="bi bi-tags me-2"></i>
                    <span>Kategori Stok</span>
                </a>

            </nav>

        @elseif ($user && $user->isUmkm())

            {{-- UMKM --}}
            <div class="sidebar-label">MENU UTAMA</div>

            <nav class="nav-menu">

                <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/stok-bahan') }}"
                class="nav-link {{ request()->is('stok-bahan*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Stok Bahan</span>
                </a>

                <a href="{{ url('/pembelian') }}"
                class="nav-link {{ request()->is('pembelian*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i>
                    <span>Pembelian</span>
                </a>

                <a href="{{ url('/pengeluaran') }}"
                class="nav-link {{ request()->is('pengeluaran*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Pengeluaran</span>
                </a>

                <div class="sidebar-label mt-4">ANALISIS & DATA</div>

                <a href="{{ url('/analisis-data') }}"
                class="nav-link {{ request()->is('analisis-data*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Analisis Data</span>
                </a>

                <a href="{{ url('/rekap-laporan') }}"
                class="nav-link {{ request()->is('rekap-laporan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Rekap Laporan</span>
                </a>

                <a href="{{ url('/import-export') }}"
                class="nav-link {{ request()->is('import-export*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Import / Export</span>
                </a>

                <a href="{{ route('notes.index') }}"
                class="nav-link {{ request()->routeIs('notes.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i>
                    <span>Catatan</span>
                </a>     
            </nav>

        @endif

        {{-- FOOTER --}}
        <div class="sidebar-footer">
            <i class="bi bi-leaf"></i>

            <div>
                <strong>Grow Your Business</strong>
                <small>Manage smarter, grow better.</small>
            </div>
        </div>

    </aside>
