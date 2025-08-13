<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $latestBlog = Blog::orderBy('id', 'desc')->limit(5)->get();
        $products = Product::orderBy('id', 'desc')->with('category')->limit(2)->get();   
        $banners = Banner::all();         
        return view('website.home', compact('latestBlog', 'products', 'banners'));
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }

    public function product(Request $request, $id = null)
    {        
        $categories = Category::orderBy('id', 'desc')->get();                
        
        if($id != null){
            $products = Product::where('category_id', $id)->with('category')->get();            
        }else{
            $products = Product::where('category_id', $categories->first()->id)->with('category')->get();            
        }
        return view('website.product', compact('categories', 'products'));
    }

    public function product_details(Category $category, $slug = null)
    {
        $product = Product::where('url', $slug)->with('category')->first();

        return view('website.show_product', compact('product'));

    }

    public function blogs(Request $request)
    {        
        if (!empty($request->search)) {
            $data = Blog::where('blog_name', 'LIKE', '%' . $request->search . '%')
                        ->orderBy('id', 'desc')
                        ->get();
            
        } else {
            $data = Blog::orderBy('id', 'desc')->get();
        }
        
        return view('website.blogs', compact('data'));
    }

    public function blogs_details($slug)
    {        
        $blog = Blog::where('url', $slug)->first();
        $blogs = Blog::where('id', '!=', $blog->id)->orderBy('id', 'desc')->get();
        return view('website.blog_details', compact('blog', 'blogs'));
    }

}
