<?php

namespace App\Http\Controllers;

use App\Models\User;

class FriendController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('friends.index', compact('users'));
    }

    public function store(User $user)
    {
        auth()->user()->friends()->syncWithoutDetaching([$user->id]);
        $user->friends()->syncWithoutDetaching([auth()->id()]);
        
        return back()->with('success', 'Теперь вы друзья!');
    }

    public function destroy(User $user)
    {
        auth()->user()->friends()->detach($user->id);
        $user->friends()->detach(auth()->id());
        
        return back()->with('success', 'Вы больше не друзья.');
    }
}