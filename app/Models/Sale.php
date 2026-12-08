<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Sale extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'listing_id',
        'buyer_id',
        'sold_price',
        'sold_at',
    ];

    protected $casts = [
        'sold_at' => 'datetime',
    ];

    
    // La relation avec listing.
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    // La relation avec buyer_id.
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    // Permet de vérifier si une annonce à déjà été vendue.
    public function ListingAlreadySold($listingId)
    {
        return $this->where('listing_id', $listingId)->exists();
    }

    // Permet de créer une vente.
    public function CreateSale($listingId, $buyerId, $soldPrice)
    {
        return $this->create([
            'listing_id' => $listingId,
            'buyer_id' => $buyerId,
            'sold_price' => $soldPrice,
            'sold_at' => now(),
        ]);
    }


    // Permet de récupérer toutes les ventes d`un certaine utilisateur.
    public function GetSalesBySellerId($sellerId)
    {
        return $this->with(['listing.article', 'buyer'])->whereHas('listing', function ($query) use ($sellerId) 
        {
            $query->where('seller_id', $sellerId);
        })->orderByDesc('sold_at')->get();
    }
}
