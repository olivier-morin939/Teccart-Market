@extends('layouts.app')

@section('title', $title)


@section('page-class', 'page-edit-article')

@section('content')
    <!-- Le formulaire qui va modifier un article/listing -->
     <h1>Formulaire de modification d'articles a vendre</h1>
    <form class="market-form" action="{{ route('listings.update', $listing->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-field field-sellReason">
            <label for="sellReason">Pourquoi vendez-vous cet article:</label>
            <input id="sellReason" @error('sellReason') aria-invalid="true" aria-describedby="sellReason-error" @enderror type="text" name="sellReason" placeholder="Reason for selling" value="{{ old('sellReason', $listing->sellReason) }}">
            @error('sellReason')
                <p class="field-error" id="sellReason-error">{{ $message }}</p>
            @enderror
        </div>


        <div class="form-field field-title">
            <label for="title">Le nom de votre article:</label>
            <input id="title" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror type="text" name="title" placeholder="Title" value="{{ old('title', $article->title) }}">
            @error('title')
                <p class="field-error" id="title-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-price">
            <label for="price">Prix:</label>
            <input id="price" @error('price') aria-invalid="true" aria-describedby="price-error" @enderror type="number" name="price" placeholder="Price" step="0.01" value="{{ old('price', $article->price) }}">
            @error('price')
                <p class="field-error" id="price-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-description">
            <label for="description">Description:</label>
            <input id="description" @error('description') aria-invalid="true" aria-describedby="description-error" @enderror type="text" name="description" placeholder="Description" value="{{ old('description', $article->description) }}">
            @error('description')
                <p class="field-error" id="description-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-category_id">
            <label for="category_id">Catégorie:</label>
            <select id="category_id" @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror name="category_id">
                <option value="">Choisisez une option...</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>{{ $category->name }}</option>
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
                    <option value="{{ $state->id }}" @selected(old('state_id', $article->state_id) == $state->id)>{{ $state->condition }}</option>
                @endforeach
            </select>
            @error('state_id')
                <p class="field-error" id="state_id-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field field-buyed_at">
            <label for="buyed_at">Date d'achat:</label>
            <input id="buyed_at" @error('buyed_at') aria-invalid="true" aria-describedby="buyed_at-error" @enderror type="datetime-local" name="buyed_at" value="{{ old('buyed_at', \Illuminate\Support\Carbon::parse($article->buyed_at)->format('Y-m-d\TH:i')) }}">
            @error('buyed_at')
                <p class="field-error" id="buyed_at-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-actions">
            @include('partials.back-link', ['href' => url('/my-listings'), 'label' => 'Retour à mes annonces'])
            <button type="reset">Recharger</button>
            <button type="submit">Publier</button>
        </div>
    </form>

    <form class="market-form" action="{{ route('listings.updateImage', $listing->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-field">
            <label for="image">Nouvelle image (JPG, PNG ou WebP, 5 Mo maximum)</label>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" required @error('image') aria-invalid="true" aria-describedby="image-error" @enderror>
            @error('image')
                <p class="field-error" id="image-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-actions">
            <button type="submit">Remplacer l’image</button>
        </div>
    </form>
@endsection
