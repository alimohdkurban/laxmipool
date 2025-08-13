<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\File;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $data = Category::orderBy('id', 'desc')->get();
        return view('category.index', compact('data'));
    }

    public function create()
    {
        return view('category.create');

    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'heading' => 'required|string',
            'sub_heading' => 'nullable|string',
            'image' => 'nullable|mimes:png,jpg,jpeg,webp,avif,gif',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $uploadedImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/category');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/category/' . $imageName;
        }

        $category = Category::create([
            'name' => $request->name,
            'heading' => $request->heading,
            'sub_heading' => $request->sub_heading,
            'content' => $request->content,
            'image' => $uploadedImage,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        if ($category) {
            return response()->json([
                'status' => true,
                'message' => 'Category Created Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Category creation failed',
            'data' => []
        ]);
    }


    public function edit(Category $category)
    {        
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'heading' => 'required|string',
            'sub_heading' => 'nullable|string',
            'image' => 'nullable|mimes:png,jpg,jpeg,webp,avif,gif',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $uploadedImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/category');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/category/' . $imageName;
        }

        $category->update([
            'name' => $request->name,
            'heading' => $request->heading,
            'sub_heading' => $request->sub_heading,
            'content' => $request->content,  
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keywords,
            'meta_description' => $request->meta_description,          
        ]);

        if($uploadedImage != null){
            $category->update([
                'image' => $uploadedImage
            ]);
        }

        if ($category) {
            return response()->json([
                'status' => true,
                'message' => 'Category Updated Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Category Updation failed',
            'data' => []
        ]);

    }

    public function destroy(Request $request)
    {
        $cateogry = Category::find($request->id);
        if($cateogry){
            $cateogry->delete();
            return response()->json([
                'status' =>true,
                'message'=> 'Success',
                'data'=> []
            ], 200);

        }

        return response()->json([
            'status' =>false,
            'message'=> 'Failed',
            'data'=> []
        ], 200);
    }

}
