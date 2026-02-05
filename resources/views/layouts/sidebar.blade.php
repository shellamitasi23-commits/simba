<style>
    /* Spasi submenu sidebar */
    .sidebar-menu .dropdown-menu li a {
        padding: 10px 20px;
        line-height: 1.6;
    }

    .sidebar-menu .dropdown-menu li {
        margin-bottom: 4px;
    }

    .sidebar-menu .dropdown-menu li a i {
        margin-right: 10px;
    }
</style>

<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        
        {{-- LOGO BRAND --}}
        <div class="sidebar-brand">
            <a href="#">
                <img src="{{ asset('assets/img/logo-simba.png') }}" alt="Logo" 
                     style="height: 50px; width: auto; margin-right: 10px; vertical-align: middle;">
                <span style="vertical-align: middle;">POSYANDU</span>
            </a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">
                <img src="{{ asset('assets/img/logo-simba.png') }}" alt="Logo" style="height: 40px;">
            </a>
        </div>

        <ul class="sidebar-menu">

            {{-- ================= BIDAN ================= --}}
            @if (auth()->user()->role === 'bidan')
                <li class="menu-header">BIDAN</li>

                <li class="{{ request()->routeIs('bidan.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('bidan.dashboard') }}">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                </li>

                {{-- DATA MASTER --}}
                <li class="dropdown {{ request()->is('bidan/warga*', 'bidan/anak*') ? 'active' : '' }}">
                    <a href="#" class="nav-link has-dropdown">
                        <i class="fas fa-database"></i> <span>Data Master</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="{{ request()->routeIs('bidan.warga.index') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('bidan.warga.index') }}">
                                <i class="fas fa-female"></i> Data Ibu
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('bidan.anak.index') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('bidan.anak.index') }}">
                                <i class="fas fa-baby"></i> Data Anak
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- DATA KMS --}}
                <li class="dropdown {{ request()->routeIs('kms-ibu.*', 'kms-anak.*') ? 'active' : '' }}">
                    <a href="#" class="nav-link has-dropdown">
                        <i class="fas fa-notes-medical"></i> <span>Data KMS</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="{{ request()->routeIs('kms-ibu.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('kms-ibu.index') }}">
                                <i class="fas fa-female"></i> KMS Ibu
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('kms-anak.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('kms-anak.index') }}">
                                <i class="fas fa-baby"></i> KMS Anak
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('artikel.index') }}">
                        <i class="fas fa-newspaper"></i> <span>Artikel Kesehatan</span>
                    </a>
                </li>
            @endif


            {{-- ================= PETUGAS DESA ================= --}}
            @if (auth()->user()->role === 'petugas_desa')
                <li class="menu-header">PETUGAS DESA</li>

                <li class="{{ request()->routeIs('desa.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('desa.dashboard') }}">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                </li>

                {{-- MASTER DATA --}}
                <li class="dropdown {{ request()->is('desa/warga*', 'desa/anak*') ? 'active' : '' }}">
                    <a href="#" class="nav-link has-dropdown">
                        <i class="fas fa-database"></i> <span>Master Data</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="{{ request()->is('desa/warga*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('desa.warga.index') }}">
                                <i class="fas fa-female"></i> Data Warga (Ibu)
                            </a>
                        </li>
                        <li class="{{ request()->is('desa/anak*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('desa.anak.index') }}">
                                <i class="fas fa-baby"></i> Data Anak
                            </a>
                        </li>
                    </ul>
                </li>
            
                {{-- JADWAL POSYANDU --}}
                <li class="dropdown {{ request()->is('desa/jadwal-posyandu*') ? 'active' : '' }}">
                    <a href="#" class="nav-link has-dropdown">
                        <i class="fas fa-calendar-alt"></i> <span>Jadwal Posyandu</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="{{ request()->routeIs('desa.jadwal-posyandu.index') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('desa.jadwal-posyandu.index') }}">
                                <i class="fas fa-list"></i> Kelola Jadwal
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('desa.jadwal-posyandu.rekap') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('desa.jadwal-posyandu.rekap') }}">
                                <i class="fas fa-chart-bar"></i> Rekap Kehadiran
                            </a>
                        </li>
                    </ul>
                </li>
            @endif


            {{-- ================= USER / WARGA (SUDAH DIPERBAIKI) ================= --}}
            @if (auth()->user()->role === 'user')
                <li class="menu-header">WARGA</li>

                {{-- 1. DASHBOARD --}}
                <li class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('user.dashboard') }}">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                </li>

                {{-- 2. JADWAL (Link Langsung) --}}
                <li class="{{ request()->routeIs('user.jadwal.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('user.jadwal.index') }}">
                        <i class="fas fa-calendar-check"></i> <span>Jadwal & Imunisasi</span>
                    </a>
                </li>

                {{-- 3. ARTIKEL --}}
                <li class="{{ request()->routeIs('user.artikel.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('user.artikel.index') }}">
                        <i class="fas fa-newspaper"></i> <span>Artikel Kesehatan</span>
                    </a>
                </li>
{{-- 4. GRAFIK KESEHATAN --}}
<li class="dropdown {{ request()->routeIs('user.grafik.*') ? 'active' : '' }}">
    <a href="#" class="nav-link has-dropdown">
        <i class="fas fa-chart-bar"></i> <span>Grafik Saya</span>
    </a>
    <ul class="dropdown-menu">
        
        {{-- Grafik Ibu (FIX: Ganti route ke .list) --}}
        <li class="{{ request()->routeIs('user.grafik.ibu.*') ? 'active' : '' }}">
            {{-- PERBAIKAN DI SINI: Gunakan 'user.grafik.ibu.list' --}}
            <a class="nav-link" href="{{ route('user.grafik.ibu.list') }}">
                <i class="fas fa-female"></i> Grafik Ibu
            </a>
        </li>

        {{-- Grafik Anak --}}
        <li class="{{ request()->routeIs('user.grafik.anak.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('user.grafik.anak.list') }}">
                <i class="fas fa-baby"></i> Grafik Anak
            </a>
        </li>
        
    </ul>
</li>
                {{-- 5. LAYANAN CHATBOT --}}
                 <li class="menu-header">LAYANAN</li>
                 <li>
                    <a class="nav-link chatbot-trigger" href="#">
                        <i class="fas fa-robot"></i> <span>Asisten Kesehatan</span>
                    </a>
                </li>
            @endif

        </ul>
    </aside>
</div>

{{-- SCRIPT KHUSUS --}}
@if (auth()->user()->role === 'user')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hanya untuk Chatbot (Grafik sudah pakai href biasa)
    const chatbotTrigger = document.querySelector('.chatbot-trigger');

    if (chatbotTrigger) {
        chatbotTrigger.addEventListener('click', function(e) {
            e.preventDefault();

            // Tunggu sebentar untuk memastikan chatbot widget sudah dimuat
            setTimeout(function() {
                const chatbotToggle = document.getElementById('chatbot-toggle');
                const chatbotWindow = document.getElementById('chatbot-window');

                if (chatbotToggle && chatbotWindow) {
                    if (chatbotWindow.style.display === 'none' || !chatbotWindow.style.display) {
                        chatbotWindow.style.display = 'flex';
                        setTimeout(function() {
                            document.getElementById('chatbot-message-input')?.focus();
                        }, 100);
                    } else {
                        chatbotWindow.style.display = 'none';
                    }
                } else {
                    alert('Chatbot hanya tersedia di halaman Dashboard dan Artikel');
                }
            }, 100);
        });
    }
});
</script>
@endif