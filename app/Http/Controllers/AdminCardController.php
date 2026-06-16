<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 
class AdminCardController extends Controller
{
    public function index()
    {
        $cards = Card::latest()->get();
        return view('admin.cards.index', compact('cards'));
    }

    public function create()
    {
        $users = User::where('id', '!=', Auth::id())->get();

        /** @var User|null $user */
        $user = Auth::user();
        $myCards = ($user instanceof User) ? $user->cards()->orderBy('cards.id', 'asc')->get() : collect();

        $allCards = Card::orderBy('id', 'asc')->get();

        return view('admin.cards.create', compact('users', 'myCards', 'allCards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Фракція,Персонаж,Локація,Подія,Артефакт',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cards', 'public');
        }

        Card::create([
            'name' => $request->name,
            'type' => $request->type,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.cards.index')->with('success', 'Новий об’єкт Зони успішно зафіксовано!');
    }

    public function edit(Card $card)
    {
        return view('admin.cards.edit', compact('card'));
    }

    public function update(Request $request, Card $card)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Фракція,Персонаж,Локація,Подія,Артефакт',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $updateData = [
            'name' => $request->name,
            'type' => $request->type,
        ];

        if ($request->hasFile('image')) {
            if ($card->image) {
                Storage::disk('public')->delete($card->image);
            }
            $updateData['image'] = $request->file('image')->store('cards', 'public');
        }

        $card->update($updateData);

        return redirect()->route('admin.cards.index')->with('success', 'Дані картки успішно оновлено в КПК!');
    }
}