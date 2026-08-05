<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->get();

        return Inertia::render('Settings/Blog/Index', [
            'posts' => $posts,
        ]);
    }

    public function create()
    {
        return Inertia::render('Settings/Blog/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'image_path' => 'nullable|string|max:255',
            'video_url' => 'nullable|string|max:255',
            'author_name' => 'nullable|string|max:100',
            'published_at' => 'nullable|date',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $data['published_at'] ?? now();

        BlogPost::create($data);

        return redirect('/settings/blog')->with('flash.success', 'Blog post published.');
    }

    public function edit($id)
    {
        return Inertia::render('Settings/Blog/Edit', [
            'post' => BlogPost::findOrFail($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = BlogPost::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'image_path' => 'nullable|string|max:255',
            'video_url' => 'nullable|string|max:255',
            'author_name' => 'nullable|string|max:100',
            'published_at' => 'nullable|date',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $post->update($data);

        return redirect('/settings/blog')->with('flash.success', 'Blog post updated.');
    }

    public function destroy($id)
    {
        BlogPost::findOrFail($id)->delete();

        return redirect('/settings/blog')->with('flash.success', 'Blog post deleted.');
    }
}
