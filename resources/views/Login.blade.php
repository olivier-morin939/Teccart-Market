@extends('layouts.app')

@section('title', 'Connexion')

@section('page-class', 'public-page public-login')

@section('content')
<section class="public-auth">
    <aside class="public-auth-aside">
        <h2>Heureux de vous revoir !</h2>
        <p>Retrouvez votre communauté étudiante et découvrez les bonnes affaires qui vous attendent.</p>
        <img class="public-art" src="{{ asset('storage/icons/login.svg') }}" alt="">
    </aside>
    <div class="public-auth-form">
        <h1>Connexion</h1>
        <p>Connectez-vous à votre compte Teccart Market.</p>
        <form class="market-form" method="POST" action="{{ route('login') }}">
            @csrf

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

            <button type="submit">Se connecter</button>
        </form>

        <p>Vous n'avez pas de compte? <a href="{{ route('register') }}">Inscrivez-vous</a></p>
    </div>
</section>
@endsection
