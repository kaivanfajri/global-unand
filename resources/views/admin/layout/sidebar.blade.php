<body class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
      <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="">
          <img src="{{ asset('images/unand_new.jpeg') }}" class="navbar-brand-img h-100" alt="main_logo">
          <span class="ms-1 font-weight-bold">Direktorat Kerjasama</span>
        </a>
      </div>
      <hr class="horizontal dark mt-0">
      {{-- <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main"> --}}
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Dashboard</span>
            </a>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link {{ Request::is('kategori') ? 'active' : '' }} " href="{{ route('kategori') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-list text-dark text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Kategori</span>
            </a>
          </li> --}}
          <li class="nav-item">
            <a class="nav-link {{ Request::is('news') ? 'active' : '' }} " href="{{ route('news') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-newspaper text-success text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Berita</span>
            </a>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link {{ Request::is('kerjasama') ? 'active' : '' }} " href="{{ route('kerjasama') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-handshake text-warning text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Kerjasama</span>
            </a>
          </li> --}}
          <li class="nav-item">
            <a class="nav-link {{ Request::is('layanan') ? 'active' : '' }} " href="{{ route('layanan') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-cogs text-info text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Layanan</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('program') ? 'active' : '' }} " href="{{ route('program') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-code text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Program</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('kegiatan') ? 'active' : '' }} " href="{{ route('kegiatan') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-tasks text-dark text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Kegiatan</span>
            </a>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link {{ Request::is('banner') ? 'active' : '' }} " href="{{ route('banner') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-image text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Banner</span>
            </a>
          </li> --}}
          <li class="nav-item">
            <a class="nav-link {{ Request::is('strukturorganisasi') ? 'active' : '' }} " href="{{ route('strukturorganisasi') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-sitemap text-warning text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Struktur Organisasi</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('home_content') ? 'active' : '' }} " href="{{ route('home_content') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="ri-article-line text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Home User Content</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('about') ? 'active' : '' }} " href="{{ route('about') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-info-circle text-info text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">About</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('visimisi') ? 'active' : '' }} " href="{{ route('visimisi') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-eye text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Visi Misi</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('download') ? 'active' : '' }} " href="{{ route('download') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-download text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Download</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('navbar') ? 'active' : '' }} " href="{{ route('navbar') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-file text-danger text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Menu</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('page') ? 'active' : '' }} " href="{{ route('page') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-file text-danger text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Page</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('panduan') ? 'active' : '' }} " href="{{ route('panduan') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-book text-primary text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Panduan</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('user') ? 'active' : '' }} " href="{{ route('user') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">User</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('setting') ? 'active' : '' }} " href="{{ route('setting') }}">
              <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-cog text-success text-sm opacity-10"></i>
              </div>
              <span class="nav-link-text ms-1">Setting</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>
