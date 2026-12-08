@extends('layouts.app')

@section('title', $title)
@section('page-class', 'page-show-listing')

@section('content')
    @include('partials.back-link', ['href' => url('/listings'), 'label' => 'Retour aux annonces'])

    @if(session('error'))
        <p class="notice notice-error" role="alert">{{ session('error') }}</p>
    @endif
    @foreach($errors->all() as $message)
        <p class="notice notice-error" role="alert">{{ $message }}</p>
    @endforeach

    @if($article = $listing->article)
        <article class="listing-detail">
            <div class="detail-photo">
                <img src="{{ asset('storage/' . ($article->image_path ?: 'listings/default-listing.png')) }}"
                     alt="Photo de l’article : {{ $article->title }}">
            </div>
            <div class="detail-body">
                <header>
                    <p class="detail-reference">{{ $title }}</p>
                    <h1>{{ $article->title }}</h1>
                    <p class="detail-price">{{ number_format($article->price, 2, ',', ' ') }}&nbsp;$</p>
                </header>
                <section>
                    <h2>Description</h2>
                    <p>{{ $article->description }}</p>
                </section>
                <dl class="detail-facts">
                    <div><dt>Catégorie</dt><dd>{{ $article->category?->name ?? 'Non précisée' }}</dd></div>
                    <div><dt>État</dt><dd>{{ $article->state?->condition ?? 'Non précisé' }}</dd></div>
                    @if($article->buyed_at)
                        <div><dt>Date d’achat</dt><dd>{{ \Illuminate\Support\Carbon::parse($article->buyed_at)->format('d/m/Y') }}</dd></div>
                    @endif
                </dl>
                <section>
                    <h2>Motif de la vente</h2>
                    <p>{{ $listing->sellReason }}</p>
                </section>
                @can('trade')
                <section id="actions">
                    <form action="{{ url('/conversations') }}" method="POST">
                        @csrf
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}"/>
                        <button type="submit">Contacter le vendeur</button>
                    </form>
                </section>
                @endcan
            </div>
            @if($listing->created_at || $listing->updated_at)
                <footer class="detail-dates">
                    @if($listing->created_at)
                        <span>Publiée le <time datetime="{{ $listing->created_at->toAtomString() }}">{{ $listing->created_at->format('d/m/Y') }}</time></span>
                    @endif
                    @if($listing->updated_at && $listing->updated_at != $listing->created_at)
                        <span>Modifiée le <time datetime="{{ $listing->updated_at->toAtomString() }}">{{ $listing->updated_at->format('d/m/Y à H:i') }}</time></span>
                    @endif
                </footer>
            @endif
        </article>
    @else
        <h1>{{ $title }}</h1>
        <p class="empty-state">Les détails de cet article ne sont plus disponibles.</p>
    @endif
@endsection
