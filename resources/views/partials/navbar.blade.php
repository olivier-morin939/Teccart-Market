<header class="site-header">
    <nav class="site-nav" aria-label="Navigation principale">
        <a class="site-brand" href="{{ url('/') }}">
            <img src="{{ asset('teccart-market.svg') }}" width="44" height="44" alt="">
            <span>Teccart <span class="brand-market">Market</span></span>
        </a>

        <div class="site-links">
           
            @auth
                <a href="{{ url('/listings') }}" @if(request()->is('listings')) aria-current="page" @endif><i class="fa-solid fa-store fa-fw" aria-hidden="true"></i> Annonces</a>
                @cannot('admin-panel')
                <a href="{{ url('/my-listings') }}" @if(request()->is('my-listings')) aria-current="page" @endif><i class="fa-solid fa-rectangle-list fa-fw" aria-hidden="true"></i> Mes annonces</a>
                @endcannot
        
                <details class="account-menu">
                    <summary>
                        <span class="account-initials" aria-hidden="true">{{ mb_substr(trim((string) auth()->user()->fname), 0, 1) }}{{ mb_substr(trim((string) auth()->user()->lname), 0, 1) }}</span>
                        Mon compte
                    </summary>
                    <div class="account-panel">
                        <a href="{{ url('/dashboard') }}" @if(request()->is('dashboard')) aria-current="page" @endif><i class="fa-solid fa-gauge-high fa-fw" aria-hidden="true"></i> Tableau de bord</a>
                        @can('admin-panel')
                            <a href="{{ route('admin.index') }}" @if(request()->is('admin*')) aria-current="page" @endif><i class="fa-solid fa-shield-halved fa-fw" aria-hidden="true"></i> Panneau d’administration</a>
                        @else
                        <a href="{{ url('/conversations') }}" @if(request()->is('conversations*')) aria-current="page" @endif><i class="fa-solid fa-comments fa-fw" aria-hidden="true"></i> Mes conversations @if($unreadMessageCount > 0)<span class="nav-unread" aria-label="{{ $unreadMessageCount }} messages non lus">{{ $unreadMessageCount }}</span>@endif</a>
                        <a href="{{ url('/my-offers') }}" @if(request()->is('my-offers')) aria-current="page" @endif><i class="fa-solid fa-tags fa-fw" aria-hidden="true"></i> Mes offres @if($unreadOfferCount > 0)<span class="nav-unread" aria-label="{{ $unreadOfferCount }} offres non lues">{{ $unreadOfferCount }}</span>@endif</a>
                        <a href="{{ url('/my-commands') }}" @if(request()->is('my-commands')) aria-current="page" @endif><i class="fa-solid fa-bag-shopping fa-fw" aria-hidden="true"></i> Mes commandes</a>
                        <a href="{{ url('/my-sells') }}" @if(request()->is('my-sells')) aria-current="page" @endif><i class="fa-solid fa-cash-register fa-fw" aria-hidden="true"></i> Mes ventes</a>
                        @endcan
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="site-logout" type="submit"><i class="fa-solid fa-right-from-bracket fa-fw" aria-hidden="true"></i> Déconnexion</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif><i class="fa-solid fa-house fa-fw" aria-hidden="true"></i> Accueil</a>
                <a href="{{ url('/about') }}" @if(request()->is('about')) aria-current="page" @endif><i class="fa-solid fa-circle-info fa-fw" aria-hidden="true"></i> À propos</a>
                <a href="{{ url('/contact') }}" @if(request()->is('contact')) aria-current="page" @endif><i class="fa-solid fa-envelope fa-fw" aria-hidden="true"></i> Contact</a>
                <a href="{{ route('login') }}" @if(request()->is('login')) aria-current="page" @endif><i class="fa-solid fa-right-to-bracket fa-fw" aria-hidden="true"></i> Connexion</a>
                <a href="{{ route('register') }}" @if(request()->is('register')) aria-current="page" @endif><i class="fa-solid fa-user-plus fa-fw" aria-hidden="true"></i> Inscription</a>
            @endauth
        </div>
    </nav>
</header>
