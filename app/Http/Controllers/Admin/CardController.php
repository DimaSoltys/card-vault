<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{

    public function index()
    {
        $cards = Card::latest()->get();
        return view('admin.cards.index', compact('cards'));
    }

    public function create()
    {
        return view('admin.cards.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'game_series' => 'required|string|max:255',
        'rarity' => 'required|string',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
    ]);

    $data = $request->except('image');

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('cards', 'public');
        $data['image_path'] = $path;
    }

    Card::create($data);

    return redirect()->route('admin.cards.index')->with('success', 'Картку успішно додано разом із зображенням!');
}

    public function destroy(Card $card)
    {
        $card->delete();
        return redirect()->route('admin.cards.index')->with('success', 'Картку видалено.');
    }
}