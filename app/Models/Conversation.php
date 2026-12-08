<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'listing_id'
    ];

    // Relation avec l`utilisateur associée.
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relation avec le second utilisateur associée.
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Relation avec l`annonce associée.
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    // Contrainte 1 a 1.
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany('sent_at');
    }

    // Contrainte 1 a N.
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // Permet de récupérer toutes les conversations d`un utilisateur.
    public function GetAllConversationsByUserId($id)
    {
        return $this->with(['sender:id,fname,lname', 'receiver:id,fname,lname', 'listing.article', 'latestMessage'])
            ->withCount(['messages as unread_messages_count' => function ($query) use ($id) {
                $query->where('receiver_id', $id)
                    ->whereNull('read_at');
            }])
            ->where('sender_id', $id)
            ->orWhere('receiver_id', $id)
            ->orderByDesc('id')
            ->get()
            ->sortByDesc(fn ($conversation) => $conversation->latestMessage?->sent_at ?? $conversation->created_at)
            ->values();
    }

    // Permet de créer une conversation.
    public function CreateConversation($senderId, $receiverId, $listingId){
        return $this->create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'listing_id' => $listingId
        ]);
    }

    // Permet de récupérer une conversation déjà existante.
    public function GetConversationById($id, $userId)
    {
        return $this->with(['sender', 'receiver', 'listing'])
            ->whereKey($id)
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
            })
            ->firstOrFail();
    }

    // Permet de supprimer une conversation déjà existante.
    public function DeleteConversationById($id, $userId)
    {
        return $this->GetConversationById($id, $userId)->delete();
    }
}
