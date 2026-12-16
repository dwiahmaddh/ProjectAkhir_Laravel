<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show(string $slug)
    {
        // Admin yang login boleh melihat pratinjau draft; pengunjung hanya artikel published
        $post = Post::with(['category', 'user'])
            ->where('slug', $slug)
            ->when(! auth()->check(), fn ($q) => $q->published())
            ->firstOrFail();

        if (! auth()->check()) {
            $post->increment('views');
        }

        $related = Post::published()
            ->with(['category', 'user'])
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $comments = $post->comments()->where('status', 'approved')->latest()->get();

        return view('frontend.detail', compact('post', 'related', 'comments'));
    }

    public function storeComment(Request $request, string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'content' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        Comment::create($data + ['post_id' => $post->id, 'status' => 'approved']);

        return redirect()->to(route('article.show', $post->slug).'#comments')
            ->with('success', 'Komentar berhasil dikirim.');
    }
}
