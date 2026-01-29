<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.show', compact('categories'));
    }


    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $req)
    {
        $data = $req->validate(
            [
                "name" => "required|string|max:50",
                "description" => "string|max:255"
            ]
        );

        $category = new Category();
        $category->name = $data['name'];
        $category->id = null;
        $category->description = $data['description'];
        $category->save();
        return redirect()->route('admin.categories');
    }
    public function edit(Request $req)
    {
        $data = $req->getPayload()->all();
        $category = Category::find($data['id']);
        return view('admin.categories.edit',compact('category'));
    }
    public function update(Request $req)
    {
        $data = $req->getPayload()->all();
        Category::find($data['id'])->update([
            "name" => $data['name'],
            "description" => $data['description']
        ]);
        return redirect()->route('admin.categories');
    }

    public function destroy(Request $req)
    {
        $data = $req->getPayload()->all();
        Category::destroy([$data['id']]);
        return redirect()->route('admin.categories');
    }
}
