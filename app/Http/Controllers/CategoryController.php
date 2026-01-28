<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::findAll();
        return view('');
    }

    public function show()
    {
        $posts = Category::find(1)->posts;
    }
    public function store(Request $req)
    {
        $data = $req->validate([
            "name"=>"required|string|max:50",
            "description"=>"string|max:255"
            ]
        );

        $category = new Category();
        $category->name = $data['name'];
        $category->id = null;
        $category->description = $data['description'];
        $result =$category->save();
        if ($result) {
            $categories = Category::all();
            return view('categories_managment', $categories);
        }
    }
    public function update(Request $req)
    {
        $data = $req->getPayload()->all();
        $category = Category::find($data['id'])->update([
            "name" => $data['name'],
            "description" => $data['description']
        ]);
        return view('categories_managment', $category);
    }

    public function destroy(Request $req)
    {
        $data = $req->getPayload()->all();
    }
}
