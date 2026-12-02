<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            color: #1f2937;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* NAVBAR */
        .kursusku-navbar {
            width: 100%;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid #e5e7eb;
            position: relative;
            z-index: 1000;
        }

        .kursusku-navbar-inner {
            max-width: 1140px;
            min-height: 70px;
            margin: auto;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kursusku-brand {
            color: #2563eb;
            font-size: 23px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .kursusku-brand:hover {
            color: #1d4ed8;
        }

        .kursusku-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-left: auto;
        }

        .kursusku-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .kursusku-menu a {
            display: block;
            padding: 10px 12px;
            color: #374151;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            white-space: nowrap;
            transition: 0.2s;
        }

        .kursusku-menu a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        /* DROPDOWN LOGOUT */
        .kursusku-dropdown {
            position: relative;
        }

        .kursusku-logout {
            background: #ffffff;
            border: 1px solid #dc3545;
            color: #dc3545;
            padding: 8px 15px;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s;
        }

        .kursusku-logout:hover {
            background: #dc3545;
            color: #ffffff;
        }

        .kursusku-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 220px;
            padding: 15px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
            z-index: 2000;
        }

        .kursusku-dropdown-menu.show {
            display: block;
        }

        .kursusku-role-title {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .kursusku-role-name {
            color: #1f2937;
            font-size: 15px;
        }

        .kursusku-dropdown-menu hr {
            margin: 12px 0;
        }

        main {
            min-height: 75vh;
        }

        footer {
            background-color: #ffffff;
            color: #6b7280;
        }

        /* TAMPILAN HP */
        @media (max-width: 768px) {
            .kursusku-navbar-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .kursusku-right {
                width: 100%;
                align-items: flex-start;
                flex-direction: column;
                margin-left: 0;
            }

            .kursusku-menu {
                width: 100%;
                align-items: stretch;
                flex-direction: column;
            }

            .kursusku-menu a {
                padding: 9px 5px;
            }

            .kursusku-dropdown-menu {
                left: 0;
                right: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="kursusku-navbar">
        <div class="kursusku-navbar-inner">

            <!-- KIRI: KURSUSKU -->
            <a class="kursusku-brand"
               href="{{ auth()->check() ? route('home') : route('login') }}">
                KursusKu
            </a>

            <!-- KANAN: MENU DAN LOGOUT -->
            @auth
                <div class="kursusku-right">

                    <ul class="kursusku-menu">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('courses.index') }}">Kursus</a></li>
                        <li><a href="{{ route('registration') }}">Pendaftaran</a></li>
                        <li><a href="{{ route('enrollments.index') }}">Data Peserta</a></li>
                        <li><a href="{{ route('profile') }}">Profil</a></li>
                    </ul>

                    <!-- TOMBOL DROPDOWN -->
                    <div class="kursusku-dropdown">

                        <button
                            type="button"
                            class="kursusku-logout"
                            id="logoutDropdown"
                            aria-expanded="false">
                            Logout ▼
                        </button>

                        <!-- PANEL INFORMASI ROLE -->
                        <div class="kursusku-dropdown-menu"
                             id="logoutDropdownMenu">

                            <span class="kursusku-role-title">
                                Anda masuk sebagai
                            </span>

                            <strong class="kursusku-role-name">
                                Role: {{ ucfirst(auth()->user()->role) }}
                            </strong>

                            <hr>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="btn btn-danger btn-sm w-100">
                                    Logout
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            @endauth

            <!-- SAAT BELUM LOGIN -->
            @guest
                <div class="ms-auto">
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Login
                    </a>
                </div>
            @endguest

        </div>
    </nav>

    <!-- ISI HALAMAN -->
    <main>
        <div class="container py-4">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="border-top py-3 mt-4">
        <div class="container text-center small">
            &copy; {{ date('Y') }} KursusKu &mdash; Platform Pendaftaran Kursus
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('logoutDropdown');
            const menu = document.getElementById('logoutDropdownMenu');

            if (button && menu) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();

                    menu.classList.toggle('show');

                    const isOpen = menu.classList.contains('show');
                    button.setAttribute('aria-expanded', isOpen);
                });

                document.addEventListener('click', function (event) {
                    if (!menu.contains(event.target) &&
                        !button.contains(event.target)) {
                        menu.classList.remove('show');
                        button.setAttribute('aria-expanded', 'false');
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        menu.classList.remove('show');
                        button.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>