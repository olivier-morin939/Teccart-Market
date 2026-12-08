@extends('layouts.app')

@section('title', 'Créer un compte')

@section('page-class', 'public-page public-register')

@section('content')
<section class="public-auth">
    <aside class="public-auth-aside">
        <h2>Rejoignez la communauté !</h2>
        <p>Achetez intelligemment, partagez vos ressources et donnez une seconde vie à votre matériel scolaire.</p>
        <ul>
            <li><img src="{{ asset('storage/icons/wallet.svg') }}" alt=""> Économisez sur votre matériel scolaire.</li>
            <li><img src="{{ asset('storage/icons/chat.svg') }}" alt=""> Échangez avec d’autres étudiants.</li>
            <li><img src="{{ asset('storage/icons/reuse.svg') }}" alt=""> Donnez une seconde vie à vos articles.</li>
        </ul>
        <img class="public-art" src="{{ asset('storage/icons/register.svg') }}" alt="">
    </aside>
    <div class="public-auth-form">
        <h1>Créer un compte</h1>
        <p>Commencez votre aventure avec Teccart Market.</p>
        <form class="market-form" method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-field field-fname">
                <label for="fname"><img src="{{ asset('storage/icons/user.svg') }}" alt=""> Prénom</label>
                <input id="fname" @error('fname') aria-invalid="true" aria-describedby="fname-error" @enderror type="text" name="fname" value="{{ old('fname') }}" required>
                @error('fname')
                    <p class="field-error" id="fname-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field field-lname">
                <label for="lname"><img src="{{ asset('storage/icons/user.svg') }}" alt=""> Nom</label>
                <input id="lname" @error('lname') aria-invalid="true" aria-describedby="lname-error" @enderror type="text" name="lname" value="{{ old('lname') }}" required>
                @error('lname')
                    <p class="field-error" id="lname-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field field-email">
                <label for="email"><img src="{{ asset('storage/icons/mail.svg') }}" alt=""> Adresse courriel</label>
                <input id="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field field-password">
                <label for="password"><img src="{{ asset('storage/icons/lock.svg') }}" alt=""> Mot de passe</label>
                <input id="password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror type="password" name="password" required>
                @error('password')
                    <p class="field-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field field-password_confirmation">
                <label for="password_confirmation"><img src="{{ asset('storage/icons/lock.svg') }}" alt=""> Confirmer le mot de passe</label>
                <input id="password_confirmation" @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror type="password" name="password_confirmation" required>
                @error('password_confirmation')
                    <p class="field-error" id="password_confirmation-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Créer mon compte</button>
        </form>

        <p>Vous avez déjà un compte? <a href="{{ route('login') }}">Se connecter</a></p>
    </div>
</section>
@endsection
