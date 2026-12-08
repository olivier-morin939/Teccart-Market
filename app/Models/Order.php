<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
     protected $fillable = [
        'listing_id',
        'buyer_id',
        'total_price',
        'status',
        'paid_at',
    ];

    // La relation avec listing
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    // La relation avec l`acheteur
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    // Permet de créer une order pour une annonce.
    public function CreateOrder($listingId, $buyerId, $totalPrice)
    {
        return $this->create([
            'listing_id' => $listingId,
            'buyer_id' => $buyerId,
            'total_price' => $totalPrice,
            'status' => 'bought',
            'paid_at' => now(),
        ]);
    }


    // Permet de récupérer une order pour une annonce selon un utilisateur.
    public function GetOrdersByBuyerId($buyerId)
    {
        return $this->with(['listing.article'])
            ->withExists(['listing as legacy_purchase' => function ($listing) {
                $listing->whereExists(function ($sale) {
                    $sale->selectRaw('1')->from('sales')
                        ->whereColumn('sales.listing_id', 'listings.id')
                        ->whereColumn('sales.buyer_id', 'orders.buyer_id');
                });
            }])
            ->where('buyer_id', $buyerId)
            ->orderByDesc('created_at')
            ->get();
    }
}
