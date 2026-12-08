@extends('layouts.app')
@section('title', $title)
@section('page-class', 'public-page public-home')
@section('content')
<section class="public-hero">
    <div>
        <p class="public-kicker">Par les étudiants, pour les étudiants</p>
        <h1>Étudiez plus.<br>Dépensez moins.</h1>
        <p>Achetez, vendez et donnez une seconde vie à votre matériel scolaire au sein de la communauté Teccart.</p>
        <div class="public-actions">
            <a class="public-button" href="{{ url('/listings') }}">Explorer les annonces</a>
            @cannot('admin-panel')
                <a class="public-button public-button--light" href="{{ auth()->check() ? url('/my-listings') : route('login') }}">Vendre un article</a>
            @endcannot
        </div>
    </div>
    <img class="public-art" src="{{ asset('storage/icons/market.svg') }}" alt="">
</section>
<section class="public-section">
    <h2>Explorer par catégorie</h2>
    <p>Trouvez facilement ce dont vous avez besoin.</p>
    <div class="public-grid">
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/book.svg') }}" alt=""><h3>Livres et manuels</h3><p>Des références pour vos cours.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/laptop.svg') }}" alt=""><h3>Informatique</h3><p>Ordinateurs et périphériques.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/chip.svg') }}" alt=""><h3>Électronique</h3><p>Composants et accessoires.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/school.svg') }}" alt=""><h3>Matériel scolaire</h3><p>De quoi vous équiper pour la session.</p></article>
</div>
</section>
<section class="public-section">
    <h2>Découvrez les bonnes affaires</h2>
    <p>Exemples d’annonces</p>
    <div class="public-grid public-grid--three">
        @foreach([
            ['storage/icons/calculatrice.svg', 'Matériel scolaire', 'Calculatrice scientifique', 'Calculatrice en bon état, idéale pour les cours de mathématiques.', '18'],
            ['storage/icons/books-illustration.svg', 'Livres et manuels', 'Manuel de circuits électriques', 'Manuel de cours avec quelques annotations utiles.', '25'],
            ['storage/icons/kit.svg', 'Électronique', 'Kit de prototypage', 'Plaque d’essai, fils et composants électroniques pour les travaux pratiques.', '12'],
        ] as [$photo, $category, $name, $description, $price])
            <article class="public-tile public-product">
                <img src="{{ asset($photo) }}" alt="" loading="lazy">
                <small>{{ $category }}</small>
                <h3>{{ $name }}</h3>
                <p>{{ $description }}</p>
                <strong>{{ $price }}&nbsp;$</strong>
            </article>
        @endforeach
    </div>
</section>
<section class="public-section">
    <h2>Comment ça fonctionne ?</h2>
    <ol class="public-grid public-grid--three public-steps">
        <li class="public-tile"><span>1</span><h3>Créez votre compte</h3><p>Inscrivez-vous pour participer au marché étudiant.</p></li>
        <li class="public-tile"><span>2</span><h3>Trouvez ou publiez un article</h3><p>Parcourez le catalogue ou proposez votre matériel.</p></li>
        <li class="public-tile"><span>3</span><h3>Échangez avec les autres étudiants</h3><p>Discutez en privé pour vous entendre sur les détails.</p></li>
    </ol>
</section>
<section class="public-section public-cta">
    <h2>Du matériel que vous n’utilisez plus ?</h2>
    <p>Donnez-lui une seconde vie et faites-en profiter un autre étudiant.</p>
    <a class="public-button" href="{{ auth()->check() ? url('/listings') : route('register') }}">Rejoindre la communauté</a>
</section>
@endsection
