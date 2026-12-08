@extends('layouts.app')
@section('title', $title)
@section('content')
    @include('partials.back-link', ['href' => route('admin.index'), 'label' => 'Panneau d’administration'])
    <h1>{{ $title }}</h1>
    <div class="admin-table-wrap" tabindex="0" role="region" aria-label="{{ $title }}">
        <table class="admin-table">
            <thead>
                <tr>
                    @foreach($columns as $column)
                        <th scope="col">{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <th scope="row">{{ $row->id }}</th>
                        @include($rowView)
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) }}">Aucun résultat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $rows->links() }}</div>
@endsection
