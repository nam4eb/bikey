<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return \App\Models\News::latest()->paginate(10);
    }

    public function show($slug)
    {
        $news = \App\Models\News::where('slug', $slug)->firstOrFail();
        $news->increment('view_count');
        $news->load(['comments.user' => function ($query) {
            $query->select('id', 'name');
        }]);
        return $news;
    }
}
