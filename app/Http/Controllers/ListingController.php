<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Categorie;
use App\Models\Listing;
use App\Models\User;
class ListingController extends Controller
{
    protected $ListingObj;
    protected $StateObj;
    protected $CategorieObj;
    protected $UserObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->ListingObj = new Listing();
        $this->StateObj = new State();
        $this->CategorieObj = new Categorie();
        $this->UserObj = new User();
    }

    ///<summary>
    // Affiche le catalogue des annonces.
    ///</summary>
    public function index(Request $request)
    {
        $query = $request->query('titre');
        $titre = is_string($query) ? trim($query) : '';
        $categories = $this->CategorieObj->GetAllCategories()->sortBy('name');
        $categoryInput = $request->query('categorie');
        $categoryId = is_string($categoryInput) && ctype_digit($categoryInput) ? (int) $categoryInput : null;
        $categoryId = $categories->contains('id', $categoryId) ? $categoryId : null;
        $listings = $this->ListingObj->GetAllListings($titre, $categoryId, $request->user()->isAdmin());

        return view('ListArticles', [
            'title' => 'Annonces',
            'listings' => $listings,
            'titre' => $titre,
            'categories' => $categories,
            'categoryId' => $categoryId,
        ]);
    }

    ///<summary>
    // Charge et affiche la fiche de l’annonce demandée.
    ///</summary>
    public function getListing($id){

        $userId = auth()->user()->id;
        $authUser = $this->UserObj->find($userId);
        $targetedListing = $this->ListingObj->GetListingById($id);
        abort_if($targetedListing === null, 404);
        $targetedListing->loadMissing(['article.category', 'article.state']);

        return view('ShowListing', ['title' => 'Annonce n° ' . $targetedListing->id, 'listing' => $targetedListing, 'user' => $authUser]);
    }


}
