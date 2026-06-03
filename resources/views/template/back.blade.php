<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Contrast Check - Dashboard Nakes</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no' name='viewport' />
    <link rel="icon" href="{{ asset('template-web') }}/assets/img/icon.ico" type="image/x-icon" />

    <script src="{{ asset('template-web') }}/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Lato:300,400,700,900"]
            },
            custom: {
                "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
                    "simple-line-icons"
                ],
                urls: ['{{ asset('template-web') }}/assets/css/fonts.min.css']
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <link rel="stylesheet" href="{{ asset('template-web') }}/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('template-web') }}/assets/css/atlantis.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <style>
        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #fcfbfe !important;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .main-panel {
            width: 100% !important;
            margin-left: 0 !important;
            padding-left: 0 !important;
            float: none !important;
            padding-top: 62px !important;
        }

        .main-header {
            width: 100% !important;
            left: 0 !important;
            position: fixed !important;
            top: 0;
            z-index: 1001;
            height: 62px !important;
            background-color: #6d28d9 !important;
        }

        .logo-header {
            width: 250px !important;
            height: 62px !important;
            background: #5b21b6 !important;
        }

        .bg-purple-gradient {
            background: linear-gradient(135deg, #6d28d9 0%, #4c1d95 100%) !important;
        }

        .text-purple-dark {
            color: #581c87 !important;
        }

        .nav-toggle,
        .sidenav-toggler,
        .topbar-toggler {
            display: none !important;
        }

        .mobile-top-bar,
        .mobile-bottom-nav {
            display: none !important;
        }

        @media (max-width: 767.98px) {
            .main-header {
                display: none !important;
            }

            .main-panel {
                padding-top: 0 !important;
                margin-top: 0 !important;
            }

            .content {
                padding: 0 !important;
                margin-top: 0 !important;
            }

            .mobile-layout-wrapper {
                margin-top: 0 !important;
                padding-top: 0 !important;
                padding-bottom: 80px !important;
            }

            .mobile-top-bar {
                display: flex !important;
                background-color: #ffffff !important;
                padding: 16px 20px;
                align-items: center;
                justify-content: space-between;
                box-shadow: 0 2px 12px rgba(109, 40, 217, 0.06);
                position: relative;
                z-index: 10;
            }

            .mobile-user-box {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .mobile-avatar {
                width: 42px;
                height: 42px;
                border-radius: 50%;
                border: 1px solid #e2e8f0;
            }

            .mobile-greeting {
                color: #64748b !important;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                font-size: 12px;
                font-weight: 500;
                margin-bottom: 2px;
                margin-top: 0;
            }

            .mobile-username {
                color: #6d28d9 !important;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                font-size: 16px;
                font-weight: 700;
                margin-top: 0;
                margin-bottom: 4px;
            }

            .mob-logout-btn {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                /* Membuat lingkaran sempurna */
                background: #ffffff;
                border: 1px solid #f1f5f9;
                /* Border tipis agar terlihat premium */
                color: #ef4444;
                /* Warna merah untuk ikon logout */
                font-size: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                /* Bayangan lembut */
                cursor: pointer;
                transition: all 0.2s ease;
                flex-shrink: 0;
                /* Mencegah tombol gepeng */
            }

            .mob-logout-btn:active {
                transform: scale(0.95);
                background-color: #fef2f2;
                /* Efek ditekan */
            }

            .mobile-top-icons {
                display: flex;
                gap: 18px;
                color: #6d28d9 !important;
                font-size: 18px;
            }

            .mobile-bottom-nav {
                display: flex !important;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 68px;
                background-color: #ffffff;
                border-top: 1px solid #edf2f7;
                box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.03);
                justify-content: space-between;
                align-items: center;
                z-index: 2000;
                padding: 0 10px;
            }

            .nav-item-mobile {
                flex: 1;
                text-align: center;
                color: #a0aec0;
                font-size: 11px;
                font-weight: 500;
                text-decoration: none !important;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 3px;
            }

            .nav-item-mobile i {
                font-size: 20px;
            }

            .nav-item-mobile.active {
                color: #6d28d9;
                font-weight: 700;
            }

            .container-desktop-only {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">

        <div class="main-header container-desktop-only">
            <div class="logo-header" data-background-color="purple">
                <a href="#" class="logo">
                    <img src="{{ asset('template-web') }}/assets/img/logo.svg" alt="navbar brand" class="navbar-brand">
                </a>
            </div>
            <nav class="navbar navbar-header navbar-expand-lg" data-background-color="purple">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"
                                aria-expanded="false">
                                <div class="avatar-sm">
                                    <img src="{{ asset('template-web') }}/assets/img/profile.jpg" alt="..."
                                        class="avatar-img rounded-circle">
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <li>
                                    <div class="user-box">
                                        <div class="u-text">
                                            <h4>{{ Auth::user()->name }}</h4>
                                            <p class="text-muted">{{ Auth::user()->email }}</p>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#">Logout</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>


        <div class="main-panel">
            <div class="content">
                <div class="mobile-top-bar">
                    <div class="mobile-user-box" style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ asset('template-web') }}/assets/img/profile4.jpg" class="mobile-avatar"
                            alt="Avatar">

                        <div style="display: flex; flex-direction: column; justify-content: center;">
                            <p class="mobile-greeting">Selamat Datang,</p>
                            <h4 class="mobile-username">Ns. {{ Auth::user()->name }}</h4>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0;">
                        @csrf
                        <button type="submit" class="mob-logout-btn">
                            <i class="fas fa-sign-out-alt"></i> </button>
                    </form>
                </div>

                @yield('konten')

                <div class="mobile-bottom-nav">
                    {{-- Beranda --}}
                    <a href="{{ route('dashboard') }}"
                        class="nav-item-mobile {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Beranda</span>
                    </a>

                    {{-- Pasien --}}
                    <a href="{{ route('pasien.index') }}"
                        class="nav-item-mobile {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                        <i class="fas fa-user"></i>
                        <span>Pasien</span>
                    </a>

                    {{-- Profil --}}
                    <a href="{{ route('profile.edit') }}" class="nav-item-mobile {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user-md"></i>
                        <span>Profil</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('template-web') }}/assets/js/core/jquery.3.2.1.min.js"></script>
    <script src="{{ asset('template-web') }}/assets/js/core/popper.min.js"></script>
    <script src="{{ asset('template-web') }}/assets/js/core/bootstrap.min.js"></script>
    <script src="{{ asset('template-web') }}/assets/js/plugin/chart.js/chart.min.js"></script>
    <script src="{{ asset('template-web') }}/assets/js/plugin/chart-circle/circles.min.js"></script>
    <script src="{{ asset('template-web') }}/assets/js/atlantis.min.js"></script>

    @include('sweetalert::alert')
</body>

</html>
