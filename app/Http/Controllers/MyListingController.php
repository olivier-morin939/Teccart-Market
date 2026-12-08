<?php

namespace App\Http\Controllers;

use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\State;
use App\Models\Categorie;
use App\Models\Listing;
use App\Models\User;
use App\Models\Article;
use App\Helpers\UploadHelper;
class MyListingController extends Controller
{

    protected $ListingObj;
    protected $StateObj;
    protected $CategorieObj;
    protected $UserObj;
    protected $ArticleObj;

    protected $UploadHelper;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct(UploadHelper $uploadHelper)
    {
        $this->ListingObj = new Listing();
        $this->StateObj = new State();
        $this->CategorieObj = new Categorie();
        $this->UserObj = new User();
        $this->ArticleObj = new Article();
        $this->UploadHelper = $uploadHelper;
    }

    ///<summary>
    // Affiche les annonces personnelles et le formulaire de publication.
    ///</summary>
    public function index()
    {

        $categories = $this->CategorieObj->GetAllCategories();
        $states = $this->StateObj->GetAllStates();
        $userId = auth()->id(); 
        $listings = $this->ListingObj->GetListingsByUserId($userId);
      
        
        return view('ListMyArticles', ['title' => 'My Listings', 'listings' => $listings, 'categories' => $categories, 'states' => $states]);
    }



    ///<summary>
    // Remplace l’image de l’article après vérification du propriétaire.
    ///</summary>
    public function updateImage(Request $request, $id){

        // Recuperer l'annonce en question par son ID
        $listing = Listing::find($id);

        if(!$listing){
            return redirect()->back()->with('error', 'La publication n\'a pas été trouvée.');
        }

        // Verifier que l'utilisateur authentifie est le proprietaire de l'annonce
        if ($listing->seller_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Tu n\'es pas le propriétaire de cette annonce.');
        }


        $article = Article::find($listing->article_id);

        if(!$article){
            return redirect()->back()->with('error', 'L\'article associé à cette annonce n\'a pas été trouvé.');
        }

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $filePath = $this->UploadHelper->uploadFile($request->file('image'), 'listings');
        if ($filePath === false) {
            return back()->withErrors(['image' => 'Impossible d’enregistrer l’image. Veuillez réessayer.']);
        }

        $previousPath = $article->image_path;
        try {
            $rowsUpdated = Article::whereKey($article->getKey())
                ->where('image_path', $previousPath)
                ->update(['image_path' => $filePath]);
        } catch (Throwable $exception) {
            $this->UploadHelper->destroyFile($filePath);
            throw $exception;
        }

        if ($rowsUpdated === 0) {
            $this->UploadHelper->destroyFile($filePath);
            return back()->withErrors(['image' => 'L’article a changé. Veuillez réessayer.']);
        }
        if ($previousPath) {
            $this->UploadHelper->destroyFile($previousPath);
        }
        return redirect("/my-listings")->with('success', 'La modification de l\'annonce a été effectuée avec succès.');

    }

    ///<summary>
    // Valide le formulaire et crée l’article et son annonce.
    ///</summary>
    public function publish(Request $request)
{
    // Valider les données reçues du formulaire
    $validatedData = $request->validate([
        'sellReason' => 'required|string',
        'title' => 'required|string|max:100',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'buyed_at' => 'required|date|before_or_equal:today',
        'category_id' => 'required|integer|exists:categories,id',
        'state_id' => 'required|integer|exists:states,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120'
    ]);

    // Récupérer l'utilisateur authentifié
    $userId = $request->user()->id;

    // Définir l'image par défaut
    $filePath = 'listings/default-listing.png';
    $imageUploaded = false;

    try {

        // Téléverser l'image si elle existe
        if ($request->hasFile('image')) {

            $filePath = $this->UploadHelper->uploadFile(
                $request->file('image'),
                'listings'
            );

            if (!$filePath) {
                return back()->withInput()->withErrors([
                    'image' => 'Impossible d’enregistrer l’image.'
                ]);
            }

            $imageUploaded = true;
        }

        // Démarrer une transaction SQL
        DB::beginTransaction();

        // Créer un nouvel article
        $newArticle = $this->ArticleObj->CreateArticle(
            $validatedData['title'],
            $validatedData['description'],
            $validatedData['price'],
            $validatedData['buyed_at'],
            $userId,
            $validatedData['category_id'],
            $validatedData['state_id'],
            $filePath
        );

        // Créer une nouvelle annonce
        $newListing = $this->ListingObj->CreateListing(
            $validatedData['sellReason'],
            $newArticle->id,
            $userId
        );

        // Vérifier les insertions
        if (!$newArticle->exists || !$newListing->exists) {
            throw new \RuntimeException(
                'Impossible de créer la publication.'
            );
        }

        // Confirmer les insertions
        DB::commit();

    } catch (Throwable $e) {

        // Annuler les insertions SQL
        DB::rollBack();

        // Supprimer l'image téléversée si nécessaire
        if ($imageUploaded) {
            try {
                $this->UploadHelper->destroyFile($filePath);
            } catch (Throwable $cleanupError) {
                report($cleanupError);
            }
        }

        // Enregistrer l'erreur dans les logs Laravel
        report($e);

        return back()->withInput()->with(
            'error',
            'La publication de l’annonce a rencontré un problème.'
        );
    }

    return back()->with(
        'success',
        'La publication de l’annonce a été effectuée avec succès !'
    );
}

    ///<summary>
    // Affiche le formulaire de modification pour le propriétaire.
    ///</summary>
    public function edit($id)
    {
        // Recuperer l'annonce en question par son ID
        $listing = Listing::find($id);

        if (!$listing) {
            return redirect()->back()->with('error', 'La publication n\'a pas été trouvée.');
        }

        // Verifier que l'utilisateur authentifie est le proprietaire de l'annonce
        if ($listing->seller_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Tu n\'es pas le propriétaire de cette annonce.');
        }

        // Recuperer l'article associe a l'annonce
        $article = Article::find($listing->article_id);

        if (!$article) {
            return redirect()->back()->with('error', 'L\'article associé à cette annonce n\'a pas été trouvé.');
        }

        // Recuperer toutes les categories et etats pour le formulaire de modification
        $categories = Categorie::all();
        $states = State::all();

        return view('EditMyArticles', [
            'title' => 'Modifier l\'annonce',
            'listing' => $listing,
            'article' => $article,
            'categories' => $categories,
            'states' => $states,
        ]);
    }


    ///<summary>
    // Valide et enregistre les modifications de l’article et de l’annonce.
    ///</summary>
    public function update(Request $request, $id)
    {
        // Recuperer l'annonce en question par son ID
        $listing = Listing::find($id);

        if(!$listing){
            return redirect()->back()->with('error', 'La publication n\'a pas été trouvée.');
        }

        // Verifier que l'utilisateur authentifie est le proprietaire de l'annonce
        if ($listing->seller_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Tu n\'es pas le propriétaire de cette annonce.');
        }

        // Valider les donnees recu du formulaire
        $validatedData = $request->validate([
            'sellReason' => 'required|string',
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'buyed_at' => 'required|date',
            'category_id' => 'required|integer',
            'state_id' => 'required|integer',
        ]);

        // Recuperer l'article associe a l'annonce
        $article = Article::find($listing->article_id);

        if(!$article){
            return redirect()->back()->with('error', 'L\'article associé à cette annonce n\'a pas été trouvé.');
        }

        // Mettre a jour les informations de l'article
        // Enregistrer les modifications de l'article dans la base de données

        $rowsUpdated = $this->ArticleObj->UpdateArticleById(
            $listing->article_id, 
            $validatedData['title'],
            $validatedData['description'],
            $validatedData['price'],
            $validatedData['buyed_at'],
            $validatedData['category_id'],
            $validatedData['state_id']
            );

        if($rowsUpdated <= 0) {
            return redirect()->back()->with('error', 'La modification de l\'annonce a échoué. Veuillez réessayer.');
        }
        
        // Mettre a jour la raison de vente dans l'annonce
        // Enregistrer les modifications de l'annonce dans la base de données
        $rowsUpdated = $this->ListingObj->UpdateListingById($id, $validatedData['sellReason']);

        if($rowsUpdated <= 0) {
            return redirect()->back()->with('error', 'La modification de l\'annonce a échoué. Veuillez réessayer.');

        }
        return redirect("/my-listings")->with('success', 'La modification de l\'annonce a été effectuée avec succès.');
    } 

    ///<summary>
    // Vérifie le propriétaire et supprime l’annonce.
    ///</summary>
    public function delete($id)
    {
        // Recuperer l'annonce en question par son ID
        $listing = $this->ListingObj->GetListingById($id);

        if (!$listing) {
            return redirect()->back()->with('error', 'La publication n\'a pas été trouvée.');
        }

        // Verifier que l'utilisateur authentifie est le proprietaire de l'annonce
        if ($listing->seller_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Tu n\'es pas le propriétaire de cette annonce.');
        }

        // Supprimer l'annonce
        $rowsAffected = $this->ListingObj->DeleteListing($id);

        if($rowsAffected <= 0) {
            return redirect()->back()->with('error', 'La suppression de l\'annonce a échoué. Veuillez réessayer.');
        }

        return redirect()->back()->with('success', 'La suppression de l\'annonce a été effectuée avec succès.');

    }

}
