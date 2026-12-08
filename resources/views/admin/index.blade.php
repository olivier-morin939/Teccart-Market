@extends('layouts.app')
@section('title', 'Panneau d’administration')
@section('content')
    @php
        $icons = [
            'Annonces' => ['store', 'gold'],
            'Ventes' => ['cash-register', 'green'],
            'Commandes' => ['bag-shopping', 'blue'],
            'Offres' => ['tags', 'peach'],
            'Utilisateurs' => ['users', 'blue'],
            'Catégories' => ['layer-group', 'green'],
        ];
        $sections = [
            ['admin.sales', 'Ventes', 'Gestion des ventes', 'Consulter toutes les ventes.'],
            ['admin.orders', 'Commandes', 'Gestion des commandes', 'Consulter les commandes.'],
            ['admin.offers', 'Offres', 'Gestion des offres', 'Consulter les offres.'],
            ['admin.listings', 'Annonces', 'Gestion des annonces', 'Consulter toutes les annonces.'],
        ];
    @endphp

    <header class="admin-heading">
        <p>Administration / Vue d’ensemble</p>
        <h1>Panneau d’administration</h1>
        <p>Retrouvez les principales informations de votre marketplace.</p>
    </header>

    <dl class="admin-counts">
        @foreach($counts as $label => $count)
            @php([$icon, $tone] = $icons[$label])
            <div class="public-tile admin-stat">
                <dt><span class="admin-icon admin-icon--{{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>{{ $label }}</dt>
                <dd>{{ $count }}</dd>
            </div>
        @endforeach
    </dl>

    <section aria-labelledby="admin-management">
        <header class="admin-heading">
            <h2 id="admin-management">Gestion de la marketplace</h2>
            <p>Accédez rapidement aux différentes sections.</p>
        </header>
        <div class="admin-links">
            @foreach($sections as [$route, $label, $name, $description])
                @php([$icon, $tone] = $icons[$label])
                <a class="public-tile" href="{{ route($route) }}">
                    <span class="admin-icon admin-icon--{{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>
                    <span><strong>{{ $name }}</strong><small>{{ $description }}</small></span>
                    <span aria-hidden="true">→</span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
