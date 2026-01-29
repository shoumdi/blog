<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Symfony\Component\HttpFoundation\Request;

class PostController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $posts = Post::with('category')->get();
        return view('admin.posts.show', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $req)
    {
        $data = $req->getPayload()->all();
        $post = new Post();
        $post->id = null;
        $post->category_id = (int)$data['category_id'];
        $post->title = $data['title'];
        $post->slug = $data['slug'];
        $post->body = $data['body'];
        $post->save();
        return redirect()->route('admin.posts');
    }

    public function update(Request $req)
    {
        $data = $req->getPayload()->all();
        Post::find((int)$data['id'])->update([
            "title" => $data['title'],
            "slug" => $data['slug'],
            "category_id" => (int) $data['category_id'],
            "body" => $data['body'],
        ]);
        return redirect()->route('admin.posts');
    }

    public function destroy(Request $req)
    {
        $data = $req->getPayload()->all();
        Category::destroy([$data['id']]);
        return redirect()->route('admin.categories');
    }
}
