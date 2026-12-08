@extends('layouts.app')

@section('title', $title)
@section('page-class', 'page-transactions')

@section('content')
    <h1>{{ $title }}</h1>

    @if(session('success'))
        <p class="notice notice-success" role="status">{{ session('success') }}</p>
    @endif

    <button type="button" aria-controls="formulaireAjout" id="toggleFormulaireAjout">
        Ouvrir le formulaire +
    </button>

    <form action="{{ route('offers.store') }}"
        method="POST"
        id="formulaireAjout"
        class="market-form"
        data-open="{{ $errors->any() ? 'true' : 'false' }}">
        @csrf

        <h2>Faire une offre</h2>

        <div class="form-field">
            <label for="listing_id">Annonce :</label>
            <select id="listing_id" name="listing_id" required>
                <option value="">Choisir une annonce...</option>
                @foreach($availableListings as $listing)
                    @if($listing->article)
                        <option value="{{ $listing->id }}" @selected(old('listing_id') == $listing->id)>
                            {{ $listing->article->title }} —
                            {{ number_format($listing->article->price, 2, ',', ' ') }} $
                        </option>
                    @endif
                @endforeach
            </select>
            @error('listing_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="offeredPrice">Montant proposé :</label>
            <input id="offeredPrice"
                type="number"
                name="offeredPrice"
                min="0.01"
                max="999999.99"
                step="0.01"
                value="{{ old('offeredPrice') }}"
                required>
            @error('offeredPrice')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        @if($availableListings->isEmpty())
            <p>Aucune annonce d’un autre vendeur n’est disponible pour une offre.</p>
        @else
            <div class="form-actions">
                <button type="reset">Effacer</button>
                <button type="submit">Envoyer l’offre</button>
            </div>
        @endif
    </form>

    <div class="transaction-grid">
        @forelse($offers as $offer)
            @php
                $sentByMe = (int) $offer->offerer_id === (int) auth()->id();
                $isReceiver = (int) $offer->receiver_id === (int) auth()->id();
                $otherUser = $sentByMe ? $offer->receiver : $offer->offerer;
                $article = $offer->article;
            @endphp

            <article class="owned-listing transaction-card">
                <div class="owned-listing-photo">
                    <img src="{{ asset('storage/' . ($article?->image_path ?: 'listings/default-listing.png')) }}"
                         alt="Photo de {{ $article?->title ?? $offer->articleName }}">
                </div>
                <div class="owned-listing-body">
                    <p class="transaction-label">{{ $sentByMe ? 'Offre envoyée' : 'Offre reçue' }}</p>
                    <header>
                        <h2>{{ $article?->title ?? $offer->articleName }}</h2>
                        <strong class="owned-listing-price">
                            {{ number_format($offer->offeredPrice, 2, ',', ' ') }}&nbsp;$
                        </strong>
                    </header>
                        @if($isReceiver)
                            <div class="listing-actions">
                                <form action="{{ route('offers.accept', $offer->id) }}" method="POST">
                                    @csrf
                                    <button type="submit">Accepter</button>
                                </form>

                                <form action="{{ route('offers.reject', $offer->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Refuser</button>
                                </form>
                            </div>
                        @endif

                    <dl class="owned-listing-facts">
                        <div>
                            <dt>{{ $sentByMe ? 'Destinataire' : 'Expéditeur' }}</dt>
                            <dd>{{ $otherUser ? trim($otherUser->fname . ' ' . $otherUser->lname) : 'Utilisateur indisponible' }}</dd>
                        </div>
                        <div><dt>Prix affiché</dt><dd>{{ number_format($offer->listedPrice, 2, ',', ' ') }}&nbsp;$</dd></div>
                        <div>
                            <dt>Date</dt>
                            <dd>{{ \Illuminate\Support\Carbon::parse($offer->created_at)->format('d/m/Y à H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </article>
        @empty
            <p class="empty-state">Tu n’as envoyé ni reçu aucune offre pour le moment.</p>
        @endforelse
    </div>
@endsection