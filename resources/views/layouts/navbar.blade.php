<nav class="navbar navbar-expand-lg main-navbar">
    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            {{-- Tombol Toggle Sidebar --}}
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
            
            {{-- Tombol Search Mobile (Hanya untuk Bidan & Petugas) --}}
            @if(auth()->user()->role !== 'user')
                <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
            @endif
        </ul>

        {{-- SEARCH BAR: Hanya muncul jika role BUKAN 'user' (warga) --}}
        @if(auth()->user()->role !== 'user')
            <div class="search-element">
                <input class="form-control" type="search" placeholder="Cari Data..." aria-label="Search" data-width="250">
                <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                <div class="search-backdrop"></div>
            </div>
        @endif
    </form>

    <ul class="navbar-nav navbar-right">
        
        {{-- MENU PROFIL (Hanya ini yang tersisa) --}}
        <li class="dropdown"><a href="#" data-toggle="dropdown"
                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                
                {{-- Foto Profil Dinamis (Inisial Nama) --}}
                <img alt="image" 
                     src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" 
                     class="rounded-circle mr-1">
                
                {{-- Nama User --}}
                <div class="d-sm-none d-lg-inline-block">
                    Hi, {{ Str::limit(auth()->user()->name, 15) }}
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                
                {{-- Menampilkan Role --}}
                <div class="dropdown-title">
                    Role: 
                    @if(auth()->user()->role == 'bidan')
                        BIDAN
                    @elseif(auth()->user()->role == 'petugas_desa')
                        PETUGAS POSYANDU
                    @else
                        WARGA
                    @endif
                </div>

                {{-- Menu Profile --}}
                <a href="#" class="dropdown-item has-icon">
                    <i class="far fa-user"></i> Profile Saya
                </a>

                {{-- Menu Settings (Disembunyikan untuk Warga) --}}
                @if(auth()->user()->role !== 'user')
                    <a href="#" class="dropdown-item has-icon">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                @endif

                <div class="dropdown-divider"></div>
                
                {{-- LOGOUT --}}
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>