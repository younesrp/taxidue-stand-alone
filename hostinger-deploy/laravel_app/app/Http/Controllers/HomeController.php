<?php

namespace App\Http\Controllers;

use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $news = News::where('active', true)->orderBy('created_at', 'desc')->get();
        return view('index', compact('news'));
    }

    public function showNews($id)
    {
        $newsItem = News::where('active', true)->findOrFail($id);
        return view('news.show', compact('newsItem'));
    }
}
