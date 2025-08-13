<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Product::orderBy('id', 'desc')->get();        
        return view('products.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::select('id','name')->orderBy('id', 'desc')->get();        
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',  
            'category' => 'required|exists:categories,id',
            'sub_heading' => 'nullable|string',
            'image' => 'nullable|mimes:png,jpg,jpeg,webp,avif,gif',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255'
        ]);

        $uploadedImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/product');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/product/' . $imageName;
        }

        $product = Product::create([
            'name' => $request->name,  
            'category_id' => $request->category,            
            'sub_heading' => $request->sub_heading,
            'content' => $request->content,
            'image' => $uploadedImage,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keywords,
            'meta_description' => $request->meta_description
        ]);

        $productSlug = Str::slug($request->name);
        $productSlug = Str::limit($productSlug, 80);

        $product->url = $productSlug;
        $product->save();

        if ($product) {
            return response()->json([
                'status' => true,
                'message' => 'Product Created Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Product creation failed',
            'data' => []
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::select('id','name')->orderBy('id', 'desc')->get();        
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',   
            'category' => 'required|exists:categories,id',         
            'sub_heading' => 'nullable|string',
            'image' => 'nullable|mimes:png,jpg,jpeg,webp,avif,gif',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255'
        ]);

        $uploadedImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/product');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/product/' . $imageName;
        }

        $product->update([
            'name' => $request->name,    
            'category_id' => $request->category,         
            'sub_heading' => $request->sub_heading,
            'content' => $request->content,            
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keywords,
            'meta_description' => $request->meta_description
        ]);

        if($uploadedImage != null){
            $product->update([
                'image' => $uploadedImage
            ]);
        }


        if ($product) {
            return response()->json([
                'status' => true,
                'message' => 'Product updated Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Product updation failed',
            'data' => []
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $product = Product::find($request->id);
        if($product){
            $product->delete();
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

    public function homepagecheck(Request $request)
    {
        $product = Product::find($request->id);

        if(!$product)
        {
            return response()->json(['status'=>false, 'message'=>'Failed']);
        }

        $product->homepage = !$product->homepage;
        if($product->save()){
            return response()->json(['status'=>true, 'message'=>'Success']);
        }else{
            return response()->json(['status'=>false, 'message'=>'Failed']);
        }
    }

}
