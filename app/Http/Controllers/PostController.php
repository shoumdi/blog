<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Symfony\Component\HttpFoundation\Request;

class PostController extends Controller
{
    public function __construct() {}

    public function index(){
        $posts = Post::findAll();
        return view('index',compact('posts'));
    }

    public function store(Request $req){
        $data = $req->getPayload()->all();
        $post = Post::create();
        return view();
    }

    public function update(){

    }

}