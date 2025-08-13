<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Blog::orderBy('id', 'desc')->get();
        return view('blog.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',            
            'image' => 'nullable|mimes:png,jpg,jpeg,webp,avif,gif',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $blogSlug = Str::slug($request->name);
        $blogSlug = Str::limit($blogSlug, 80);

        $originalSlug = $blogSlug;
        $counter = 1;
        while (Blog::where('url', $blogSlug)->exists()) {            
            $blogSlug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $url = $blogSlug;        

        $uploadedImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/blog');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/blog/' . $imageName;
        }

        $blog = Blog::create([
            'url' => $url,
            'blog_name' => $request->name,
            'image' => $uploadedImage,            
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        if ($blog) {
            return response()->json([
                'status' => true,
                'message' => 'Blog Created Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Blog creation failed',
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
    public function edit(Blog $blog)
    {
        return view('blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {

        $request->validate([
            'name' => 'required|string|max:255',            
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
            $destinationPath = public_path('uploads/blog');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/blog/' . $imageName;
        }

        $blog = $blog->update([            
            'blog_name' => $request->name,
            'image' => $uploadedImage,            
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        if ($blog) {
            return response()->json([
                'status' => true,
                'message' => 'Blog Updated Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Blog updation failed',
            'data' => []
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $blog = Blog::find($request->id);
        if(!$blog){
            return response()->json([
                'status' => false,
                'message' => 'Blog not found',
                'data' => []
            ], 200);
        }

        $blog->delete();
        return response()->json([
            'status' => true,
            'message' => 'Blog deleted Succefully',
            'data' => []
        ]);
    }
}
