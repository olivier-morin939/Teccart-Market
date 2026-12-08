<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'price',
        'buyed_at',
        'category_id',
        'state_id',
        'user_id',
        'image_path',
    ];

    // Relation avec la catégorie associée.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'category_id');
    }

    // Relation avec l`état associée.
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    // Permet de créer un nouvelle article.
    public function CreateArticle($title, $description, $price, $buyedAt, $userId, $categoryId, $stateId, $imagePath)
    {
        return $this->create([
            'title' => $title,
            'description' => $description,
            'price' => $price,
            'buyed_at' => $buyedAt,
            'category_id' => $categoryId,
            'user_id' => $userId,
            'state_id' => $stateId,
            'image_path' => $imagePath
        ]);
    }


    // Permet de modifier un article déjà existant.
    public function UpdateArticleById($articleId, $title, $description, $price, $buyedAt, $categoryId, $stateId)
    {
        return $this->where('id', $articleId)->update([
            'title' => $title,
            'description' => $description,
            'price' => $price,
            'buyed_at' => $buyedAt,
            'category_id' => $categoryId,
            'state_id' => $stateId,
        ]);
    }

    // Permet de récupérer un article déjà existant.
    public function GetArticleById($id)
    {
        return $this->with(['category', 'state'])->findOrFail($id);
    }
}
