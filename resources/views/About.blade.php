@extends('layouts.app')
@section('title', $title)
@section('page-class', 'public-page public-about')
@section('content')
<section class="public-hero"><div><h1>Une communauté qui partage</h1><p>Teccart Market rapproche les étudiants et donne une seconde vie au matériel scolaire.</p></div><img class="public-art" src="{{ asset('storage/icons/sharing.svg') }}" alt=""></section>
<section class="public-section public-story">
    <div><h2>D’un banc de labo à l’autre</h2>
        <p>À chaque fin de session, de nombreux étudiants se retrouvent avec du matériel scolaire dont ils n’ont plus besoin. Pendant ce temps, d’autres étudiants commencent leur formation et doivent acheter ces mêmes articles.</p>
        <p>Teccart Market est né d’une idée simple : faciliter les échanges entre étudiants et rendre le matériel scolaire plus accessible.</p>
    </div>
    <img class="public-art" src="{{ asset('storage/icons/books-illustration.svg') }}" alt="">
</section>
<section class="public-section public-cta"><h2>Rendre les études plus accessibles</h2><p>Notre mission est de permettre aux étudiants de trouver du matériel scolaire à prix abordable tout en encourageant la réutilisation et l’entraide au sein de leur communauté.</p></section>
<section class="public-section"><h2>Nos valeurs</h2>
<div class="public-grid">
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/wallet.svg') }}" alt=""><h3>Accessibilité</h3><p>Permettre aux étudiants de s’équiper à moindre coût.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/chat.svg') }}" alt=""><h3>Entraide</h3><p>Encourager les échanges entre étudiants.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/reuse.svg') }}" alt=""><h3>Responsabilité</h3><p>Réduire le gaspillage en donnant une seconde vie aux objets.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/check.svg') }}" alt=""><h3>Simplicité</h3><p>Proposer une plateforme intuitive et facile à utiliser.</p></article>
</div>
</section>
<section class="public-section public-cta"><h2>Ensemble, donnons une seconde vie au matériel scolaire.</h2><a class="public-button" href="{{ auth()->check() ? url('/listings') : route('register') }}">Rejoindre la communauté</a></section>
@endsection
