<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Offer extends Model
{
    public $timestamps = false;

    protected $casts = ['read_at' => 'datetime'];

    public function scopeUnreadFor(\Illuminate\Database\Eloquent\Builder $query, $userId): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('receiver_id', $userId)->whereNull('read_at');
    }

    protected $fillable = [
        'articleName',
        'listedPrice',
        'offeredPrice',
        'article_id',
        'offerer_id',
        'receiver_id',
        'listing_id',
        'created_at',
    ];

    // La relation avec article
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    // La relation avec offerer_id. (L`acheteur)
    public function offerer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'offerer_id');
    }

    // La relation avec receiver_id. (Le vendeur)
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Permet de créer une offre pour une annonce.
    public function CreateOffer(Article $article, $offererId, $receiverId, $listingId, $offeredPrice)
    {
        return $this->create([
            'articleName' => $article->title,
            'listedPrice' => $article->price,
            'offeredPrice' => $offeredPrice,
            'article_id' => $article->id,
            'offerer_id' => $offererId,
            'listing_id' => $listingId,
            'receiver_id' => $receiverId,
            'created_at' => now(),
        ]);
    }

    // Permet de récupérer une offre qui est adressée à un utilisateur.
    public function GetOfferForReceiverForUpdate($offerId, $receiverId)
    {
        return $this->whereKey($offerId)
            ->where('receiver_id', $receiverId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Permet de supprimer une offre qui est adressée à un utilisateur.
    public function DeleteReceivedOfferById($offerId, $receiverId)
    {
        return $this->whereKey($offerId)
            ->where('receiver_id', $receiverId)
            ->firstOrFail()
            ->delete();
    }

    // Permet de supprimer toutes les offres en rapport avec une annonce.
    public function DeleteOffersForListing($listingId)
    {
        return $this->where('listing_id', $listingId)->delete();
    }

    // Permet de récupérer toutes les offres en lien avec un utilisateur.
    public function GetOffersByUserId($userId)
    {
        return $this->with(['article', 'offerer', 'receiver'])->where(function ($query) use ($userId)
        {
            $query->where('offerer_id', $userId)->orWhere('receiver_id', $userId);
        })->orderByDesc('created_at')->get();
    }
}
