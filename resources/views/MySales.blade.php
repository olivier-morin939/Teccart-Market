@extends('layouts.app')

@section('title', $title)
@section('page-class', 'page-transactions')

@section('content')
    <h1>{{ $title }}</h1>

    <section class="transaction-summary" aria-labelledby="sales-total-heading">
        <h2 id="sales-total-heading">Total des ventes</h2>
        <strong>{{ number_format($sales->sum('sold_price'), 2, ',', ' ') }}&nbsp;$</strong>
        <p>Montant brut des ventes enregistrées.</p>
    </section>

    <div class="transaction-grid">
        @forelse($sales as $sale)
            @php
                $article = $sale->listing?->article;
                $buyer = $sale->buyer;
            @endphp

            <article class="owned-listing transaction-card">
                <div class="owned-listing-photo">
                    <img src="{{ asset('storage/' . ($article?->image_path ?: 'listings/default-listing.png')) }}"
                         alt="Photo de {{ $article?->title ?? 'l’article vendu' }}">
                </div>
                <div class="owned-listing-body">
                    <header>
                        <h2>{{ $article?->title ?? 'Article indisponible' }}</h2>
                        <strong class="owned-listing-price">
                            {{ number_format($sale->sold_price, 2, ',', ' ') }}&nbsp;$
                        </strong>
                    </header>

                    <dl class="owned-listing-facts">
                        <div>
                            <dt>Acheteur</dt>
                            <dd>{{ $buyer ? trim($buyer->fname . ' ' . $buyer->lname) : 'Utilisateur indisponible' }}</dd>
                        </div>
                        <div>
                            <dt>Vendue le</dt>
                            <dd>{{ $sale->sold_at->format('d/m/Y à H:i') }}</dd>
                        </div>
                    </dl>

                    @if($sale->listing)
                        <p class="transaction-link"><a href="{{ url('/listings/' . $sale->listing_id) }}">Voir l’annonce</a></p>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty-state">Tu n’as aucune vente pour le moment.</p>
        @endforelse
    </div>
@endsection