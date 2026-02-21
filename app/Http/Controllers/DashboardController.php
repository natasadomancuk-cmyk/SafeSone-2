<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Page;
use App\Models\News;
use App\Models\Story;
use Illuminate\View\View;

class DashboardController extends Controller
{
    
    public function index(): View
    {
        return view('dashboard', [
            'users' => User::all(),
            'pages' => Page::all(),
            'news' => News::orderBy('date', 'desc')->get(),
            'stories' => Story::all(),
        ]);
    }

    
    public function publicNews(): View
    {
        $news = News::orderBy('date', 'desc')->get();
        return view('news', compact('news'));
    }

   
    public function publicStories(): View
    {
        $stories = Story::all();
        return view('stories', compact('stories'));
    }
}