<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CommandController extends Controller
{
    protected $OrderObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->OrderObj = new Order();
    }
    ///<summary>
    // Affiche les commandes de la personne connectée.
    ///</summary>
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $orders = $this->OrderObj->GetOrdersByBuyerId($userId);

        $confirmationKey = 'orders.last_confirmed.' . $userId;
        $lastConfirmedId = (int) $request->session()->get($confirmationKey, 0);
        $confirmedOrder = $orders->where('status', 'bought')
            ->where('id', '>', $lastConfirmedId)
            ->sortByDesc('id')
            ->first();

        if ($confirmedOrder !== null) {
            $request->session()->put($confirmationKey, $confirmedOrder->id);
        }

        return view('MyOrders', [
            'confirmedOrder' => $confirmedOrder,
            'title' => 'Mes commandes',
            'orders' => $orders,
        ]);
    }
}
