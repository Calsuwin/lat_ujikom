<section class="bg">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark shadow-lg fixed-top" style="background-color: #2F5755;">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('beranda') }}">
                    <img src="{{ asset('storage/smk.png') }}" alt="Logo" width="60">
                    <div class="d-flex flex-column lh-1 ms-3 brand-text">
                        <span>SMK NEGERI 4</span>
                        <span>TASIKMALAYA</span>
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
                    aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse text-right" id="navbarText">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                                href="{{ route('beranda') }}">
                                <span class="bi bi-house-fill"></span> Beranda
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                                href="{{ route('profile') }}">
                                Profile Sekolah
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('eskul') ? 'active' : '' }}"
                                href="{{ route('eskul') }}">
                                Esktrakurikuler
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}"
                                href="{{ route('galeri') }}">
                                Galeri
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>