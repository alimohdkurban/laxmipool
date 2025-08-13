<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    
    public function index()
    {
        $data = Banner::orderBy('id', 'desc')->get();
        return view('banner.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('banner.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable||string|max:255',                        
            'image'=> 'required|mimes:png,jpg,jpeg,webp,avif,gif',  
            'heading' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1500'
        ]);
       
        $uploadedImage = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/banner');
            $image->move($destinationPath, $imageName);
            $uploadedImage = 'uploads/banner/' . $imageName;
        }

        $banner = Banner::create([            
            'name' => $request->name,                      
            'image' => $uploadedImage,  
            'heading' => $request->heading,  
            'description' => $request->description,            
        ]);

        if ($banner) {
            return response()->json([
                'status' => true,
                'message' => 'Banner Created Succefully',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Banner creation failed',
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
    public function edit(Banner $banner)
    {
        return view('banner.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {

        try {

            $request->validate([
                'name' => 'nullable||string|max:255',                        
                'image'=> 'required|mimes:png,jpg,jpeg,webp,avif,gif',  
                'heading' => 'nullable|string|max:500',
                'description' => 'nullable|string|max:1500'
            ]);
    
            $uploadedImage = $banner->image;
    
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('uploads/banner');
                $image->move($destinationPath, $imageName);
                $uploadedImage = 'uploads/banner/' . $imageName;
            }
    
            $banner = $banner->update([            
                'name' => $request->name,                      
                'image' => $uploadedImage,  
                'heading' => $request->heading,  
                'description' => $request->description,            
            ]);
    
            if ($banner) {
                return response()->json([
                    'status' => true,
                    'message' => 'Banner Updated Succefully',
                    'data' => []
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);            
        }
        

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $blog = Banner::find($request->id);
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
