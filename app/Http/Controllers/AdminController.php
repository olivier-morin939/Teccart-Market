<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Listing;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Sale;
use App\Models\User;

class AdminController extends Controller
{
    ///<summary>
    // Affiche le panneau et les compteurs du marché.
    ///</summary>
    public function index()
    {
        return view('admin.index', [
            'counts' => [
                'Annonces' => Listing::count(),
                'Ventes' => Sale::count(),
                'Commandes' => Order::count(),
                'Offres' => Offer::count(),
                'Utilisateurs' => User::count(),
                'Catégories' => Categorie::count(),
            ],
        ]);
    }

    ///<summary>
    // Affiche le tableau « Toutes les ventes ».
    ///</summary>
    public function sales()
    {
        return view('admin.table', [
            'title' => 'Toutes les ventes',
            'columns' => ['N°', 'Article', 'Acheteur', 'Montant', 'Date'],
            'rows' => Sale::with(['listing.article', 'buyer'])->latest('sold_at')->orderByDesc('id')->paginate(20),
            'rowView' => 'admin.rows.sales',
        ]);
    }

    ///<summary>
    // Affiche le tableau « Toutes les commandes ».
    ///</summary>
    public function orders()
    {
        return view('admin.table', [
            'title' => 'Toutes les commandes',
            'columns' => ['N°', 'Article', 'Acheteur', 'Montant', 'Statut'],
            'rows' => Order::with(['listing.article', 'buyer'])->latest()->orderByDesc('id')->paginate(20),
            'rowView' => 'admin.rows.orders',
        ]);
    }

    ///<summary>
    // Affiche le tableau « Toutes les offres ».
    ///</summary>
    public function offers()
    {
        return view('admin.table', [
            'title' => 'Toutes les offres',
            'columns' => ['N°', 'Article', 'Expéditeur', 'Destinataire', 'Montant proposé'],
            'rows' => Offer::with(['offerer', 'receiver'])->latest()->orderByDesc('id')->paginate(20),
            'rowView' => 'admin.rows.offers',
        ]);
    }

    ///<summary>
    // Affiche le tableau « Toutes les annonces ».
    ///</summary>
    public function listings()
    {
        return view('admin.table', [
            'title' => 'Toutes les annonces',
            'columns' => ['N°', 'Titre', 'Vendeur', 'Prix', 'Statut'],
            'rows' => Listing::with(['article', 'seller'])->latest()->orderByDesc('id')->paginate(20),
            'rowView' => 'admin.rows.listings',
        ]);
    }
}
