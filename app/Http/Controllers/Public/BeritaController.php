<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('category', 'author')
            ->published()
            ->latest('published_at');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                  ->orWhere('excerpt', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        $posts = $query->paginate(9)->withQueryString();

        return view('public.berita.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = Post::with('category', 'author')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.berita.show', compact('post', 'related'));
    }
}
