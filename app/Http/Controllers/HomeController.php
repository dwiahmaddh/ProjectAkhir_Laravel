<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('s', ''));
        $categorySlug = $request->query('category');

        $posts = Post::published()
            ->with(['category', 'user'])
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($keyword !== '', fn ($q) => $q->where(function ($w) use ($keyword) {
                $w->where('title', 'like', "%{$keyword}%")
                    ->orWhere('excerpt', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%");
            }))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('frontend.home', compact('posts', 'keyword', 'categorySlug'));
    }

    public function about()
    {
        return view('frontend.about', ['author' => User::orderBy('id')->first()]);
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Message::create($data);

        return redirect()->route('contact')->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }

    public function author(int $id)
    {
        $author = User::findOrFail($id);

        $posts = $author->posts()
            ->published()
            ->with('category')
            ->latest('published_at')
            ->paginate(6);

        return view('frontend.author', compact('author', 'posts'));
    }
}
