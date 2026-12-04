<nav class="navbar navbar-expand-lg border-bottom border-light border-opacity-25" style="background-color: #1b4332;" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('homepage') }}">
            <i class="bi bi-flower1"></i>
            <span>Botanica Shop</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}"
                        @if(request()->routeIs('homepage')) aria-current="page" @endif
                        href="{{ route('homepage') }}">Home</a>
                </li>

                @if (Route::has('aboutUs'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('aboutUs') ? 'active' : '' }}"
                            href="{{ route('aboutUs') }}">Chi siamo</a>
                    </li>
                @endif

                @if (Route::has('contacts'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}"
                            href="{{ route('contacts') }}">Contatti</a>
                    </li>
                @endif

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('articles.*') ? 'active' : '' }}"
                        href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Catalogo Piante
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('articles.index') ? 'active' : '' }}"
                                href="{{ route('articles.index') }}">Tutte le piante</a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('articles.create') ? 'active' : '' }}"
                                href="{{ route('articles.create') }}">Aggiungi pianta</a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tags.create') ? 'active' : '' }}"
                        href="{{ route('tags.create') }}">Nuovo Tag</a>
                </li>
            </ul>
        </div>
    </div>
</nav>