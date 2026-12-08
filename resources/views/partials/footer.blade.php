<footer class="site-footer">
    @auth
        <small>&copy; {{ now()->year }} Teccart Market | Olivier Morin. Tous droits réservés.</small>
        <br>
        <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Accueil</a>
        <span>|</span>
        <a href="{{ url('/about') }}" @if(request()->is('about')) aria-current="page" @endif>À propos</a>
        <span>|</span>
        <a href="{{ url('/contact') }}" @if(request()->is('contact')) aria-current="page" @endif>Contact</a>
    @else
        <small>&copy; {{ now()->year }} Teccart Market | Olivier Morin. Tous droits réservés.</small>
    @endauth
    
</footer>
