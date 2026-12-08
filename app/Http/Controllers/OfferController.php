<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Listing;
use App\Models\Sale;
use Illuminate\Http\Request;

class OfferController extends Controller
{

    protected $OfferObj;
    protected $ListingObj;

    protected $SaleObj;

    protected $OrderObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->OfferObj = new Offer();
        $this->ListingObj = new Listing();
        $this->SaleObj = new Sale();
        $this->OrderObj = new Order();
    }

    ///<summary>
    // Affiche les offres et les annonces admissibles.
    ///</summary>
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $this->OfferObj->unreadFor($userId)->update(['read_at' => now()]);
        $offers = $this->OfferObj->GetOffersByUserId($userId);
        $availableListings = $this->ListingObj->GetListingsAvailableForOffers($userId);

        return view('MyOffers', [
            'title' => 'Mes offres',
            'offers' => $offers,
            'availableListings' => $availableListings,
        ]);
    }

    ///<summary>
    // Valide et enregistre une offre sur l’annonce choisie.
    ///</summary>
    public function store(Request $request)
    {
        $userId = $request->user()->id;

        $data = $request->validate([
            'listing_id' => ['required', 'integer', 'exists:listings,id'],
            'offeredPrice' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
        ]);

        DB::transaction(function () use ($data, $userId) {
            $listing = $this->ListingObj->GetListingForUpdate($data['listing_id']);
            $error = match (true) {
                (int) $listing->seller_id === (int) $userId => 'Tu ne peux pas faire une offre sur ta propre annonce.',
                $listing->status !== 'listed' || $this->SaleObj->ListingAlreadySold($listing->id) => 'Cette annonce n’est plus disponible.',
                default => null,
            };
            if ($error !== null) {
                throw \Illuminate\Validation\ValidationException::withMessages(['listing_id' => $error]);
            }
            abort_if($listing->article === null, 404);

            $this->OfferObj->CreateOffer(
                $listing->article,
                $userId,
                $listing->seller_id,
                $listing->id,
                $data['offeredPrice']
            );
        }, 3);

        return redirect('/my-offers')->with('success', 'Ton offre a été envoyée.');
    }

    public function accept($offerId)
    {
        $userId = auth()->id();

        $accepted = DB::transaction(function () use ($offerId, $userId) {
            $offer = $this->OfferObj->GetOfferForReceiverForUpdate($offerId, $userId);
            abort_if($offer->offerer?->isAdmin(), 403);
            $listing = $this->ListingObj->GetListingForUpdate($offer->listing_id);

            abort_unless((int) $listing->seller_id === (int) $userId, 404);

            if ($listing->status !== 'listed' || $this->SaleObj->ListingAlreadySold($listing->id)) {
                return false;
            }

            $this->OrderObj->CreateOrder(
                $listing->id,
                $offer->offerer_id,
                $offer->offeredPrice
            );

            $this->SaleObj->CreateSale(
                $listing->id,
                $offer->offerer_id,
                $offer->offeredPrice
            );

            $listing->status = 'bought';
            $listing->saveOrFail();

            // Une seule offre peut aboutir à la vente de cette annonce.
            $this->OfferObj->DeleteOffersForListing($listing->id);

            return true;
        }, 3);

        if (!$accepted) {
            return redirect('/my-offers')->with('error', 'Cette annonce n’est plus disponible.');
        }

        return redirect('/my-offers')->with('success', 'Offre acceptée et vente créée.');
    }

    public function reject($offerId)
    {
        $this->OfferObj->DeleteReceivedOfferById($offerId, auth()->id());

        return redirect('/my-offers')->with('success', 'Offre refusée.');
    }
}
