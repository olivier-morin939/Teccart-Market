@extends('layouts.app')

@section('title', $title)

@section('page-class', 'page-list-articles')

@section('content')
    <header class="public-hero catalog-hero">
        <div>
            <p class="public-kicker">Le marché étudiant</p>
            <h1>Trouvez votre prochaine bonne affaire.</h1>
            <p>Du matériel scolaire à prix abordable, entre étudiants.</p>

            <form class="market-form catalog-search" method="GET" action="{{ url('/listings') }}" role="search">
                @if($categoryId !== null)
                    <input type="hidden" name="categorie" value="{{ $categoryId }}">
                @endif
                <div class="form-field">
                    <label for="catalog-title"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Rechercher par titre</label>
                    <input id="catalog-title" type="search" name="titre" value="{{ $titre }}" placeholder="Rechercher un article...">
                </div>
                <button type="submit"><i class="fa-solid fa-magnifying-glass fa-fw" aria-hidden="true"></i> Rechercher <i class="fa-solid fa-arrow-right fa-fw" aria-hidden="true"></i></button>
                @if($titre !== '')
                    <a href="{{ url()->query('/listings', $categoryId === null ? [] : ['categorie' => $categoryId]) }}">Effacer</a>
                @endif
            </form>
        </div>
        <img class="public-art" src="{{ asset('storage/icons/market.svg') }}" alt="">
    </header>

    @php($titleParams = $titre === '' ? [] : ['titre' => $titre])
    <nav class="catalog-categories" aria-label="Filtrer par catégorie">
        @include('partials.category-filter', ['label' => 'Toutes les catégories', 'params' => $titleParams, 'active' => $categoryId === null])
        @foreach($categories as $category)
            @include('partials.category-filter', [
                'label' => $category->name,
                'params' => $titleParams + ['categorie' => $category->id],
                'active' => $categoryId === (int) $category->id,
            ])
        @endforeach
    </nav>

    <header class="catalog-heading">
        <h2>{{ $categories->firstWhere('id', $categoryId)?->name ?? 'Toutes les annonces' }}</h2>
        <p>{{ $listings->count() }} {{ $listings->count() > 1 ? 'annonces' : 'annonce' }}</p>
    </header>
    <div class="catalog-grid">
        @forelse($listings as $listing)
            @php($article = $listing->article)
            <article class="catalog-card">
                <div class="catalog-photo">
                    <img src="{{ asset('storage/' . ($article?->image_path ?: 'listings/default-listing.png')) }}"
                         alt="{{ $article?->image_path && $article->image_path !== 'listings/default-listing.png' ? $article->title : '' }}" @if($loop->index > 2) loading="lazy" @endif>
                </div>
                <div class="catalog-details">
                    @if($article?->category)
                        <p class="catalog-card-category">{{ $article->category->name }}</p>
                    @endif
                    <h3>{{ $article?->title ?? 'Annonce n° ' . $listing->id }}</h3>
                    @if($article)
                        <p class="catalog-price">{{ number_format($article->price, 2, ',', ' ') }}&nbsp;$</p>
                        @if($article->state)
                            <p class="catalog-condition">Occasion · {{ $article->state->condition }}</p>
                        @endif
                    @endif
                </div>
                <a class="catalog-card-link" href="{{ url('/listings/' . $listing->id) }}"
                   aria-label="Voir l’annonce : {{ $article?->title ?? 'Annonce n° ' . $listing->id }}">Voir l’annonce</a>
            </article>
        @empty
            <div class="empty-state catalog-empty">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <h3>Aucune annonce trouvée</h3>
                <p>Essayez une autre recherche ou sélectionnez une autre catégorie.</p>
                <a href="{{ url('/listings') }}">Réinitialiser les filtres</a>
            </div>
        @endforelse
    </div>
@endsection
