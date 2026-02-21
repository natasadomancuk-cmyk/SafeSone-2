<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Page;
use App\Models\News;
use App\Models\Story;
use App\Models\SafeRequest;
use Illuminate\Http\Request;

class SafeRequestController extends Controller
{
    
    public function index()
    {
        $users = User::where('email', '!=', 'admin@gmail.com')->get();
        $pages = Page::all();
        
        $news = News::latest()->get();
        $stories = Story::all();

       
        $stats = [
            'total_users' => User::count(),
            'total_news' => News::count(),
            'total_stories' => Story::count(),
        ];

        return view('dashboard', compact('users', 'pages', 'news', 'stories', 'stats'));
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:5|max:100',
            'contact' => 'required|string|max:255',
            'type' => 'required|string',
            'message' => 'required|string|min:10',
        ]);

        SafeRequest::create($validated);

        return back()->with('success', 'Дякуємо за звернення!');
    }

    
    public function storeNews(Request $request) 
    {
        
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'source' => 'required|string',
            'date' => 'required',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
        ]);

       
        News::create($data); 

        return back()->with('success', 'Новину успішно додано!');
    }

    
    public function storeStory(Request $request) 
    {
        $data = $request->validate([
            'title' => 'required|string',
            'start' => 'required|string',
            'flags' => 'required|string',
            'end' => 'required|string',
        ]);
        Story::create($data);

        return back()->with('success', 'Історію успішно додано!');
    }
    public function updatePage(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        
        $page->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Сторінку оновлено успішно!');
    }
    public function destroyNews($id)
    {
        News::findOrFail($id)->delete();
        return back()->with('status', 'Новину видалено');
    }
    public function destroyStory($id)
    {
        Story::findOrFail($id)->delete();
        return back()->with('status', 'Історію видалено');
    }
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Користувача видалено');
    }
}