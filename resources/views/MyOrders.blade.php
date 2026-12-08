@extends('layouts.app')

@section('title', $title)
@section('page-class', 'page-transactions')

@section('content')
    <h1>{{ $title }}</h1>

    @if(isset($confirmedOrder))
        @include('partials.order-confirmation', ['order' => $confirmedOrder])
    @endif


    @php
        $statusLabels = [
            'listed' => 'En vente',
            'bought' => 'Achetée',
            'pending' => 'En attente',
            'cancelled' => 'Annulée',
        ];
    @endphp

    @php
        $isBought = fn ($order) => in_array($order->status, ['bought', 'paid', 'completed'], true)
            || ($order->status === 'pending' && $order->legacy_purchase);
        $totalSpent = $orders->filter($isBought)->sum('total_price');
    @endphp
    <section class="transaction-summary" aria-labelledby="orders-total-heading">
        <h2 id="orders-total-heading">Total dépensé</h2>
        <strong>{{ number_format($totalSpent, 2, ',', ' ') }}&nbsp;$</strong>
        <p>Total des achats finalisés.</p>
    </section>

    <div class="transaction-grid">
        @forelse($orders as $order)
            @php($article = $order->listing?->article)

            <article class="owned-listing transaction-card">
                <div class="owned-listing-photo">
                    <img src="{{ asset('storage/' . ($article?->image_path ?: 'listings/default-listing.png')) }}"
                         alt="Photo de {{ $article?->title ?? 'l’article commandé' }}">
                </div>
                <div class="owned-listing-body">
                    <header>
                        <h2>{{ $article?->title ?? 'Article indisponible' }}</h2>
                        <strong class="owned-listing-price">
                            {{ number_format($order->total_price, 2, ',', ' ') }}&nbsp;$
                        </strong>
                    </header>

                    <dl class="owned-listing-facts">
                        <div><dt>Statut</dt><dd>{{ $isBought($order) ? 'Achetée' : ($statusLabels[$order->status] ?? ucfirst($order->status)) }}</dd></div>
                        <div>
                            <dt>Commandée le</dt>
                            <dd>{{ $order->created_at->format('d/m/Y à H:i') }}</dd>
                        </div>
                        @if($order->paid_at)
                            <div>
                                <dt>Payée le</dt>
                                <dd>{{ \Illuminate\Support\Carbon::parse($order->paid_at)->format('d/m/Y à H:i') }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if($order->listing)
                        <p class="transaction-link"><a href="{{ url('/listings/' . $order->listing_id) }}">Voir l’annonce</a></p>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty-state">Tu n’as aucune commande pour le moment.</p>
        @endforelse
    </div>
@endsection