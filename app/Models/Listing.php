<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Builder;

class Listing extends Model
{
    protected $fillable = [
        'sellReason',
        'article_id',
        'seller_id',
        'created_at',
        'modified_at'
    ];

    // Crée l’annonce liée à un article.
    public function CreateListing($sellReason, $articleId, $sellerId): self
    {
        return $this->create([
            'sellReason' => $sellReason,
            'article_id' => $articleId,
            'seller_id' => $sellerId,
        ]);
    }

    // Récupère le vendeur de cette annonce.
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // La relation vers un article.
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    // Permet la récupération de toute les annonces qui ne sont pas déjà vendues.
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('listings.status', 'listed')->whereNotExists(function ($sales) {
            $sales->selectRaw('1')->from('sales')->whereColumn('sales.listing_id', 'listings.id');
        });
    }

    // Permet la récupération de toute les annonces.
    // Récupère les annonces selon le titre, la catégorie et les droits de consultation.
    public function GetAllListings(string $titre = '', ?int $categoryId = null, bool $includeUnavailable = false)
    {
        $query = $this->with(['article.category', 'article.state']);
        if (!$includeUnavailable) {
            $query->available();
        }
        if ($titre !== '') {
            $pattern = '%' . strtr($titre, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $query->whereHas('article', fn ($article) => $article->whereRaw("title LIKE ? ESCAPE '!'", [$pattern]));
        }

        if ($categoryId !== null) {
            $query->whereHas('article', fn ($article) => $article->where('category_id', $categoryId));
        }

        return $query->latest()
            ->orderByDesc('id')
            ->get();
    }

    // Permet la récupération d`une annonce déjà existante.
    public function GetListingsByUserId($userId)
    {
        return $this->with('article')->where('seller_id', $userId)->get();
    }

    // Permet la récupération de tout les annonces.
    public function GetListingsAvailableForOffers($userId)
    {
        return $this->available()->with('article')->where('seller_id', '!=', $userId)->whereHas('article')->orderByDesc('id')->get();
    }

    // Permet la modifiation d`une annonce déjà existante.
    public function GetListingForUpdate($id)
    {
        return $this->whereKey($id)->lockForUpdate()->firstOrFail();
    }

    // Permet de trier les annonces selon leurs titres.
    public function GetFilteredListingsByTitle($titre)
    {
        return $this->GetAllListings($titre);
    }

    
    // Permet de récupérer une annonce déjà existante.
    public function GetListingById($id)
    {
        return $this->with('article')->find($id);
    }

    // Permet de modifier une annonce déjà existante.
    public function UpdateListingById($listingId, $sellReason)
    {
        return $this->where('id', $listingId)->update([
            'sellReason' => $sellReason
        ]);
    }

    // Permet de supprimer une annonce déjà existante.
    public function DeleteListing($id)
    {
        $listingToDelete = $this->GetListingById($id);
        return $this->with("articles")->where('id', $id)->delete();
    }

}
