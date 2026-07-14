<nav class="navbar navbar-expand-lg spkn-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-mark">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="15" cy="15" r="15" fill="#1B3B6F"/>
                    <path d="M15 6L21 10V16C21 20 18.5 22.8 15 24C11.5 22.8 9 20 9 16V10L15 6Z" fill="#D9A441"/>
                </svg>
            </span>
            <span class="brand-text">Komite SPKN</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#spknNav" aria-controls="spknNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="spknNav">
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                @foreach ($menus as $menu)
                    <li class="nav-item {{ !empty($menu['dropdown']) ? 'dropdown' : '' }}">
                        @if (!empty($menu['active']))
                            <a class="nav-link nav-pill-active" href="{{ $menu['url'] }}">{{ $menu['label'] }}</a>
                        @elseif (!empty($menu['dropdown']))
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ $menu['label'] }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Profil</a></li>
                                <li><a class="dropdown-item" href="#">Struktur Organisasi</a></li>
                                <li><a class="dropdown-item" href="#">Dasar Hukum</a></li>
                            </ul>
                        @else
                            <a class="nav-link" href="{{ $menu['url'] }}">{{ $menu['label'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>