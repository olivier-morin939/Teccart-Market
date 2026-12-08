@extends('layouts.app')

@section('title', $title)
@section('page-class', 'page-conversations')

@section('content')
    <header class="conversation-header">
        @include('partials.back-link', ['href' => url('/conversations'), 'label' => 'Retour à mes conversations'])
        <h1>Conversation avec {{ trim($receiverUser->fname . ' ' . $receiverUser->lname) }}</h1>
        @if($concernedArticle)
            <p>Au sujet de l’annonce : {{ $concernedArticle->title }}</p>
        @endif
    </header>

    <section class="conversation-panel" aria-label="Messages">
        <div class="conversation-thread" role="log" aria-live="polite">
            @forelse($conversationContent as $message)
                @php($isMine = (int) $message->sender_id === (int) $senderUser->id)
                <article class="conversation-message {{ $isMine ? 'conversation-message--mine' : 'conversation-message--theirs' }}">
                    <div class="conversation-bubble">
                        <p>{{ $message->content }}</p>
                        @if($message->sent_at)
                            <time datetime="{{ $message->sent_at->toAtomString() }}">{{ $message->sent_at->format('d/m/Y à H:i') }}</time>
                        @endif
                    </div>
                </article>
            @empty
                <p class="conversation-empty">Aucun message pour le moment. Envoyez le premier message.</p>
            @endforelse
        </div>

        <form class="conversation-form" action="{{ route('conversation.messages.store', $conversation->id) }}" method="POST">
            @csrf
            <label class="sr-only" for="message-content">Votre message</label>
            <textarea
                id="message-content"
                name="content"
                rows="2"
                maxlength="5000"
                placeholder="Écrivez un message..."
                required
            >{{ old('content') }}</textarea>
            <button type="submit">Envoyer</button>
            @error('content')
                <p class="conversation-error" role="alert">{{ $message }}</p>
            @enderror
        </form>
    </section>
@endsection
