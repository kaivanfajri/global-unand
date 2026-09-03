<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 "
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="{{ route('home_admin') }}">
            <img src="{{ asset('images/unand_new.jpeg') }}" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold">Hilirisasi Riset Unand</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main" style="height: 100%;">
        <ul class="navbar-nav">
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Menu</h6>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('/home') ? 'active' : '' }}" href="{{ route('home_admin') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

			<li class="nav-item">
                <a class="nav-link {{ request()->is('panduan') ? 'active' : '' }}" href="{{ route('panduan') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-book-bookmark text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Buku Panduan Sistem</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('kategori') ? 'active' : '' }}" href="{{ route('kategori') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-collection text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Kategori</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('produk') ? 'active' : '' }}" href="{{ route('produk') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-bag-17 text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Produk</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('produkimage') ? 'active' : '' }}" href="{{ route('produkimage') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-image text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Foto Produk</span>
                </a>
            </li>

            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->is('berita') ? 'active' : '' }}" href="{{ route('berita') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-paper-diploma text-success text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Berita</span>
                </a>
            </li> --}}

			<li class="nav-item">
                <a class="nav-link {{ request()->is('event') ? 'active' : '' }}" href="{{ route('event') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-paper-diploma text-success text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Event</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('masadepan') ? 'active' : '' }}" href="{{ route('masadepan') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-archive-2 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Tugas dan Fungsi</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('keahlian') ? 'active' : '' }}" href="{{ route('keahlian') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-atom text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Keahlian</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ route('about') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-badge text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">About</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('menu') ? 'active' : '' }}" href="{{ route('menu') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-bullet-list-67 text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Menu Navbar</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('page') ? 'active' : '' }}" href="{{ route('page') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-ungroup text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Page</span>
                </a>
            </li>

            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->is('banner') ? 'active' : '' }}" href="{{ route('banner') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-copy-04 text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Banner</span>
                </a>
            </li> --}}

            <li class="nav-item">
                <a class="nav-link {{ request()->is('user') ? 'active' : '' }}" href="{{ route('user') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">User</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('client') ? 'active' : '' }}" href="{{ route('client') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-copy-04 text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Client</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('setting') ? 'active' : '' }}" href="{{ route('setting') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-settings-gear-65 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Setting</span>
                </a>
            </li>

            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <div class="sidenav-footer mx-3 mt-4">
                    <button class="btn btn-dark btn-sm w-100 mb-3" type="submit" onclick="return confirm('Anda Yakin Ingin Logout ?');">Logout</button>
                </div>
            </form>
        </ul>
    </div>

</aside>

