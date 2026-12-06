<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        if ($this->isAdmin()) {
            $posts = Post::latest('id')->paginate(10);

            return view('admin.posts.index', compact('posts'));
        }

        // Publik hanya melihat artikel yang statusnya dipublikasikan
        $posts = Post::where('status', true)
            ->latest('published_at')->latest('id')
            ->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['image'] = $this->storeUpload($request, 'image');

        Post::create($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        abort_unless($post->status, 404);

        return view('blog.show', compact('post'));
    }

    public function edit(string $id)
    {
        $post = Post::findOrFail($id);

        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($new = $this->storeUpload($request, 'image')) {
            $this->deleteUpload($post->image);
            $data['image'] = $new;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $this->deleteUpload($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['required', 'string'],
            'content' => ['required', 'string'],
            'author' => ['required', 'string', 'max:255'],
            'published_at' => ['required', 'date'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ];
    }
}
