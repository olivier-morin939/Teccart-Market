@php
    $icon = match (\Illuminate\Support\Str::slug($label)) {
        'toutes-les-categories' => 'fa-border-all',
        'informatique', 'ordinateurs' => 'fa-laptop',
        'electronique' => 'fa-microchip',
        'manuels', 'livres', 'manuels-scolaires' => 'fa-book-open',
        'accessoires' => 'fa-bag-shopping',
        'accessoires-scolaires', 'fournitures-scolaires' => 'fa-pen-ruler',
        default => 'fa-tag',
    };
@endphp
<a href="{{ url()->query('/listings', $params) }}" @if($active) aria-current="true" @endif>
    <i class="fa-solid {{ $icon }} fa-fw" aria-hidden="true"></i>
    <span>{{ $label }}</span>
    <i class="fa-solid fa-arrow-right fa-fw" aria-hidden="true"></i>
</a>
