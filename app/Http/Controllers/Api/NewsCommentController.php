<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NewsCommentController extends Controller
{
    public function store(Request $request, \App\Models\News $news)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment = $news->comments()->create([
            'content' => $request->input('content'),
            'user_id' => $request->user()->id,
        ]);

        return $comment->load('user:id,name');
    }
}
