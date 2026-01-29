<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Symfony\Component\HttpFoundation\Request;

class PostController extends Controller
{
    public function __construct() {}

    public function userIndex(Request $req)
    {
        $categories = Category::all();
        $selectedCat = $req->query('category', null);
        if($selectedCat) $posts = Post::with('category')->where("category_id","=",$selectedCat )->get();
        else $posts = Post::with('category')->get();
        return view('user.index', compact('posts', 'categories'));
    }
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

    public function edit(Request $req)
    {
        $id = $req->getPayload()->get('id');
        $post = Post::find((int) $id);
        // dd($post);
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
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
        Post::find($data['id'])->update([
            "title" => $data['title'],
            "slug" => $data['slug'],
            "category_id" => (int)$data['category_id'],
            "body" => $data['body']
        ]);
        return redirect()->route('admin.posts');
    }

    public function destroy(Request $req)
    {
        $data = $req->getPayload()->all();
        Post::destroy([$data['id']]);
        return redirect()->route('admin.posts');
    }
}
