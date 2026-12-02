<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">
            KursusKu
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarKursusKu"
                aria-controls="navbarKursusKu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarKursusKu">

            <ul class="navbar-nav ms-4 me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('courses.index') }}">
                        Kursus
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('registration') }}">
                        Pendaftaran
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('enrollments.index') }}">
                            Data Peserta
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile') }}">
                            Profil
                        </a>
                    </li>
                @endauth

            </ul>

            @guest
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Login
                </a>
            @endguest

            @auth
                <div class="dropdown ms-auto">

                    <button
                        class="btn btn-outline-danger dropdown-toggle"
                        type="button"
                        id="logoutDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Logout
                    </button>

                    <div class="dropdown-menu dropdown-menu-end p-3"
                         aria-labelledby="logoutDropdown"
                         style="min-width: 210px;">

                        <div class="mb-2">
                            <small class="text-muted d-block">
                                Anda masuk sebagai
                            </small>

                            <strong>
                                Role: {{ ucfirst(auth()->user()->role) }}
                            </strong>
                        </div>

                        <hr class="my-2">

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-danger btn-sm w-100">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>
            @endauth

        </div>
    </div>
</nav>