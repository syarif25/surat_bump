@props(['title' => 'Dashboard', 'activeMenu' => 'dashboard'])

<!doctype html>
<html lang="id" data-bs-navbar-position="vertical">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>{{ $title ? $title . ' - ' : '' }}e-Surat BUMP</title>
    <link rel="icon" type="image/png" href="{{ asset('p2s2_fav.png') }}"/>
    
    <!-- Tabler Core CSS -->
    <link href="{{ asset('vendor/tabler/css/tabler.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet"/>
    
    <!-- Bootstrap 5 Bundle JS (Modal, Tooltip, Popover support) -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Tabler Core JS -->
    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <!-- Alpine.js -->
    <script defer src="{{ asset('vendor/alpinejs/alpine.min.js') }}"></script>
    
    <style>
        @import url('https://rsms.me/inter/inter.css');
        :root {
            --tblr-font-sans-serif: 'Inter', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }
        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- BEGIN SIDEBAR (Tabler Official Vertical Layout) -->
        <aside class="navbar navbar-vertical navbar-expand-lg">
            <div class="container-fluid">
                <!-- Mobile Toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Brand / Logo -->
                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <img src="{{ asset('p2s2.png') }}" alt="Logo e-Surat BUMP" width="28" height="28" class="rounded" style="object-fit: contain;">
                        <span class="fs-2 fw-bold text-dark">e-Surat BUMP</span>
                    </a>
                </h1>

                <!-- Mobile User Avatar (Shown on mobile only) -->
                <div class="navbar-nav flex-row d-lg-none">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                            <span class="avatar avatar-sm bg-primary-lt text-primary fw-bold">AD</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="#" class="dropdown-item">Profil Saya</a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <li class="nav-item {{ $activeMenu === 'dashboard' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                                </span>
                                <span class="nav-link-title">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-section-title">Persuratan</li>

                        <li class="nav-item {{ $activeMenu === 'pengajuan' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pengajuan.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 11v6"/><path d="M9 14l3 -3l3 3"/></svg>
                                </span>
                                <span class="nav-link-title">Pengajuan Surat</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'arsip' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pengajuan.arsip') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 4m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"/><path d="M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-10"/><path d="M10 12l4 0"/></svg>
                                </span>
                                <span class="nav-link-title">Arsip Pengajuan</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'arsip-masuk' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pengajuan.arsip_masuk') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"/><path d="M4 13h3l3 3h4l3 -3h3"/></svg>
                                </span>
                                <span class="nav-link-title">Arsip Surat Masuk</span>
                            </a>
                        </li>

                        <li class="nav-section-title">Master Data</li>

                        <li class="nav-item {{ $activeMenu === 'manajemen-pengajuan' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pengajuan.manajemen') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/><path d="M9 12l.01 0"/><path d="M13 12l2 0"/><path d="M9 16l.01 0"/><path d="M13 16l2 0"/></svg>
                                </span>
                                <span class="nav-link-title">Manaj. Pengajuan</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'manajemen-log' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pengajuan.log') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg>
                                </span>
                                <span class="nav-link-title">Manajemen Log</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'pengguna' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pengguna.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                </span>
                                <span class="nav-link-title">Pengguna</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'lembaga' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('lembaga.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/></svg>
                                </span>
                                <span class="nav-link-title">Lembaga</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'jabatan' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('jabatan.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"/><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2"/><path d="M12 12l0 .01"/><path d="M3 13a20 20 0 0 0 18 0"/></svg>
                                </span>
                                <span class="nav-link-title">Jabatan</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'kode_arsip' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('kode_arsip.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 4m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"/><path d="M3 8l18 0"/><path d="M9 12l6 0"/><path d="M9 16l3 0"/></svg>
                                </span>
                                <span class="nav-link-title">Kode Arsip</span>
                            </a>
                        </li>

                        <li class="nav-item {{ $activeMenu === 'jenis_surat' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('jenis_surat.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 15l2 2l4 -4"/></svg>
                                </span>
                                <span class="nav-link-title">Jenis Surat</span>
                            </a>
                        </li>

                        <li class="nav-item mt-3 border-top pt-2">
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="nav-link text-danger w-100 border-0 bg-transparent text-start">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block text-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/></svg>
                                    </span>
                                    <span class="nav-link-title fw-medium">Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <!-- Desktop User Block in Sidebar Footer (Pinned to bottom) -->
                <div class="navbar-footer d-none d-lg-block">
                    <ul class="navbar-nav">
                        <li class="nav-item dropup">
                            <a href="#" class="nav-link" data-bs-toggle="dropdown" aria-label="Open user menu">
                                <span class="avatar avatar-sm bg-primary-lt text-primary fw-bold me-2">AD</span>
                                <span class="nav-link-title">
                                    {{ session('mock_user.name', 'Administrator') }}
                                    <div class="small text-secondary">{{ session('mock_user.role', 'Pengelola Persuratan') }}</div>
                                </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#">Profil Saya</a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                    </ul>
                </div>
            </div>
        </aside>
        <!-- END SIDEBAR -->

        <!-- Page Content Wrapper -->
        <div class="page-wrapper">
            {{ $slot }}

            <footer class="footer footer-transparent d-print-none border-top mt-auto py-3">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <span class="text-secondary small">e-Surat BUMP &bull; Tabler UI</span>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <span class="text-secondary small">&copy; {{ date('Y') }} Sistem Informasi Tata Persuratan & Disposisi.</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
