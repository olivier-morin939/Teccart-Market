@extends('layouts.app')
@section('title', $title)
@section('page-class', 'public-page public-contact')
@section('content')
<section class="public-hero"><div><h1>Comment pouvons-nous vous aider ?</h1><p>Une question sur Teccart Market ? Retrouvez ici les informations utiles.</p></div><img class="public-art" src="{{ asset('storage/icons/contact.svg') }}" alt=""></section>
<section class="public-section"><h2>Coordonnées</h2><p>Coordonnées fictives utilisées dans le cadre du projet scolaire.</p>
<div class="public-grid">
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/mail.svg') }}" alt=""><h3>Courriel</h3><p>comptoir@teccart-market.example</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/pin.svg') }}" alt=""><h3>Point de rencontre</h3><p>Pavillon des ateliers, local B-012.</p></article>
    <article class="public-tile"><img class="public-icon" src="{{ asset('storage/icons/clock.svg') }}" alt=""><h3>Heures de présence</h3><p>Les mardis et jeudis, de 12 h à 13 h 30.</p></article>
</div>
</section>
<section class="public-section public-faq"><h2>Questions fréquentes</h2>
<details><summary>Comment publier une annonce ?</summary><p>Connectez-vous, ouvrez « Mes annonces », puis le formulaire de publication.</p></details>
<details><summary>Comment modifier le prix d’une annonce ?</summary><p>Dans « Mes annonces », sélectionnez « Modifier » sur l’article concerné.</p></details>
<details><summary>Que faire lorsque mon article est vendu ?</summary><p>Lorsqu’un achat est finalisé sur la plateforme, l’annonce disparaît du catalogue des articles disponibles.</p></details>
<details><summary>À qui s’adresse Teccart Market ?</summary><p>La plateforme est destinée à la communauté étudiante.</p></details>
<details><summary>Quels articles puis-je vendre ?</summary><p>Des manuels, des calculatrices, du matériel informatique, électronique et scolaire.</p></details>
</section>
@endsection
