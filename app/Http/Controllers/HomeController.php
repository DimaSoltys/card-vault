<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class HomeController extends Controller
{
    public function index()
    {

        $cards = Card::orderBy('id', 'asc')->get();
        
        $userCards = [];
        
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user(); 
  
            $userCards = $user->cards()->pluck('card_user.quantity', 'cards.id')->toArray();
        }

        return view('home', compact('cards', 'userCards'));
    }
}