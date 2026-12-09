<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Album $album)
    {
        $request->validate(['text' => 'required|string']);
        
        Comment::create([
            'album_id' => $album->id,
            'user_id' => auth()->id(),
            'text' => $request->text,
        ]);

        return back()->with('success', 'Комментарий добавлен!');
    }
}