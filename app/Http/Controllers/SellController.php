<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SellController extends Controller
{

    protected $SaleObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->SaleObj = new Sale();
    }

    ///<summary>
    // Affiche les ventes de la personne connectée.
    ///</summary>
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $sales = $this->SaleObj->GetSalesBySellerId($userId);

        return view('MySales', [
            'title' => 'Mes ventes',
            'sales' => $sales,
        ]);
    }
}
