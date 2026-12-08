@extends('layouts.app')

@section('title', $title)

@section('page-class', 'page-conversations')

@section('content')
    <h1>Mes conversations</h1>

    @if(session('success'))
        <p class="notice notice-success" role="status">{{ session('success') }}</p>
    @endif

    @if($conversations->isEmpty())
        <div class="empty-state">
            <p>Vous n’avez pas encore de conversation. Ouvrez une annonce pour contacter son vendeur.</p>
            <a href="{{ url('/listings') }}">Parcourir les annonces</a>
        </div>
    @else
        <ul class="inbox-list">
            @foreach($conversations as $conversation)
                @php
                    $contact = $conversation->sender_id == $user->id ? $conversation->receiver : $conversation->sender;
                    $article = $conversation->listing?->article;
                    $message = $conversation->latestMessage;
                    $activity = $message?->sent_at ?? $conversation->created_at;
                @endphp
                <li @class(['inbox-row', 'inbox-row--unread' => $conversation->unread_messages_count > 0])>
                    <img class="inbox-photo" src="{{ asset('storage/' . ($article?->image_path ?: 'listings/default-listing.png')) }}" alt="" loading="lazy">
                    <div class="inbox-content">
                        <div class="inbox-heading">
                            <h2>{{ $contact ? trim($contact->fname . ' ' . $contact->lname) : 'Utilisateur indisponible' }}</h2>
                            @if($conversation->unread_messages_count > 0)
                                <span class="unread-badge" aria-label="{{ $conversation->unread_messages_count }} message(s) non lu(s)">{{ $conversation->unread_messages_count }} non lu{{ $conversation->unread_messages_count > 1 ? 's' : '' }}</span>
                            @endif
                            @if($activity)
                                <time datetime="{{ $activity->toAtomString() }}">{{ $activity->format('d/m/Y à H:i') }}</time>
                            @endif
                        </div>
                        @if($article)
                            <a href="{{ url('/listings/' . $conversation->listing_id) }}">{{ $article->title }}</a>
                        @else
                            <p class="inbox-unavailable">Annonce indisponible</p>
                        @endif
                        <p class="inbox-preview">
                            @if($message)
                                @if($message->sender_id == $user->id)<strong>Vous · </strong>@endif{{ $message->content }}
                            @else
                                Aucun message pour le moment.
                            @endif
                        </p>
                    </div>
                    <div class="inbox-actions">
                        <a class="inbox-open" href="{{ route('conversation.getConversation', $conversation->id) }}">Ouvrir</a>
                        <form action="{{ route('conversation.deleteConversation', $conversation->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="inbox-delete" type="submit">Supprimer</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
