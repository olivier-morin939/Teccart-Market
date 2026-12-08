@extends('layouts.app')

@section('title', $title)

@section('page-class', 'page-my-listings')

@section('content')

    <h1>Mes annonces</h1>
    <button type="button" aria-controls="formulaireAjout" id="toggleFormulaireAjout">Ouvrir le formulaire +</button>

    <!-- Le formulaire qui va creer un article et ensuite un listing-->
    <form action="{{ route('listings.publish') }}" method="POST" enctype="multipart/form-data" id="formulaireAjout" class="market-form" data-open="{{ $errors->any() ? 'true' : 'false' }}">
        <h2>Formulaire de publication d'articles a vendre</h2>
        @csrf
        <div class="form-field field-sellReason">
            <label for="sellReason">Pourquoi vendez-vous cet article:</label>
            <input id="sellReason" @error('sellReason') aria-invalid="true" aria-describedby="sellReason-error" @enderror type="text" name="sellReason" placeholder="La raison de la vente" value="{{ old('sellReason') }}">
            @error('sellReason')
                <p class="field-error" id="sellReason-error">{{ $message }}</p>
            @enderror
        </div>


        <div class="form-field field-title">
            <label for="title">Le nom de votre article:</label>
            <input id="title" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror type="text" name="title" placeholder="Titre" value="{{ old('title') }}">
            @error('title')
                <p class="field-error" id="title-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-price">
            <label for="price">Prix:</label>
            <input id="price" @error('price') aria-invalid="true" aria-describedby="price-error" @enderror type="number" name="price" placeholder="Prix" step="0.01" value="{{ old('price') }}">
            @error('price')
                <p class="field-error" id="price-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-description">
            <label for="description">Description:</label>
            <input id="description" @error('description') aria-invalid="true" aria-describedby="description-error" @enderror type="text" name="description" placeholder="Description" value="{{ old('description') }}">
            @error('description')
                <p class="field-error" id="description-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-category_id">
            <label for="category_id">Catégorie:</label>
            <select id="category_id" @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror name="category_id">
                <option value="">Choisisez une option...</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="field-error" id="category_id-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-state_id">
            <label for="state_id">État:</label>
            <select id="state_id" @error('state_id') aria-invalid="true" aria-describedby="state_id-error" @enderror name="state_id">
                <option value="">Choisisez une option...</option>
                @foreach($states as $state)
                    <option value="{{ $state->id }}" @selected(old('state_id') == $state->id)>{{ $state->condition }}</option>
                @endforeach
            </select>
            @error('state_id')
                <p class="field-error" id="state_id-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-buyed_at">
            <label for="buyed_at">Date d'achat:</label>
            <input id="buyed_at" @error('buyed_at') aria-invalid="true" aria-describedby="buyed_at-error" @enderror type="datetime-local" name="buyed_at" value="{{ old('buyed_at') }}">
            @error('buyed_at')
                <p class="field-error" id="buyed_at-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-field">
            <label for="image">Image de l’article (facultatif, JPG ou PNG, 5 Mo maximum)</label>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png" @error('image') aria-invalid="true" aria-describedby="image-error" @enderror>
            @error('image')
                <p class="field-error" id="image-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-actions">
            <button type="reset">Effacer</button>
            <button type="submit">Publier</button>
        </div>
    </form>

    @if(session('success'))
        <p class="notice notice-success" role="status">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p class="notice notice-error" role="alert">{{ session('error') }}</p>
    @endif

    @if($listings->isEmpty())
        <p class="empty-state">Aucun article publié pour le moment.</p>
    @else
        <h2>Mes articles publiés</h2>
        @php
            $categoryNames = $categories->pluck('name', 'id');
            $stateNames = $states->pluck('condition', 'id');
        @endphp
        @foreach ($listings as $listing)
            @php($article = $listing->article)
            <article class="owned-listing">
                @if($article)
                    <div class="owned-listing-photo">
                        <img src="{{ asset('storage/' . ($article->image_path ?: 'listings/default-listing.png')) }}"
                             alt="Photo de l’article : {{ $article->title }}" loading="lazy">
                    </div>
                    <div class="owned-listing-body">
                        <header>
                            <h3>{{ $article->title }}</h3>
                            <strong class="owned-listing-price">{{ number_format($article->price, 2, ',', ' ') }}&nbsp;$</strong>
                        </header>
                        <p class="owned-listing-description">{{ $article->description }}</p>
                        <dl class="owned-listing-facts">
                            <div><dt>Catégorie</dt><dd>{{ $categoryNames->get($article->category_id) ?? 'Non précisée' }}</dd></div>
                            <div><dt>État</dt><dd>{{ $stateNames->get($article->state_id) ?? 'Non précisé' }}</dd></div>
                            <div><dt>Date d’achat</dt><dd>{{ \Illuminate\Support\Carbon::parse($article->buyed_at)->format('d/m/Y') }}</dd></div>
                            <div class="owned-listing-reason"><dt>Motif de la vente</dt><dd>{{ $listing->sellReason }}</dd></div>
                        </dl>
                    </div>
                    <footer class="owned-listing-footer">
                        <div class="owned-listing-dates">
                            @if($listing->created_at)
                                <p>Publiée le {{ $listing->created_at->format('d/m/Y à H:i') }}</p>
                            @endif
                            @if($listing->updated_at && $listing->updated_at != $listing->created_at)
                                <p>Modifiée le {{ $listing->updated_at->format('d/m/Y à H:i') }}</p>
                            @endif
                        </div>
                        <div class="listing-actions">
                            <form action="{{ route('listings.edit', $listing->id) }}" method="GET">
                                <button type="submit">Modifier</button>
                            </form>
                            <form action="{{ route('listings.delete', $listing->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </div>
                    </footer>
                @else
                    <p class="owned-listing-unavailable">Les détails de cet article ne sont plus disponibles.</p>
                @endif
            </article>
        @endforeach
    @endif
@endsection
