<?php

namespace App\Http\Controllers;
use App\Models\WebsiteSetting;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
   {
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
                    ->where('status', 1)
                    ->orderBy('id')
                    ->get();

    $featuredProducts = Product::with('category')
    ->where('status', 1)
    ->where('featured', 1)
    ->latest()
    ->take(8)
    ->get();

    $newArrivalProducts = Product::with('category')
    ->where('status', 1)
    ->where('new_arrival', 1)
    ->latest()
    ->take(8)
    ->get();

    $bestSellerProducts = Product::with('category')
    ->where('status', 1)
    ->where('best_seller', 1)
    ->latest()
    ->take(8)
    ->get();

    $trendingProducts = Product::with('category')
    ->where('status', 1)
    ->where('trending', 1)
    ->latest()
    ->take(8)
    ->get();

    $customerReviews = \App\Models\Review::with('product')
    ->where('approved', 1)
    ->latest()
    ->take(10)
    ->get();

    return view('home', compact(
        'setting',
        'categories',
        'featuredProducts',
    'newArrivalProducts',
    'bestSellerProducts',
    'trendingProducts',
    'customerReviews'
        
    ));
}

    public function about()
    {
        return view('about');
    }

    

public function products(Request $request)
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
                    ->where('status',1)
                    ->orderBy('name')
                    ->get();

    $products = Product::with([
                    'category',
                    'subCategory',
                    'images'
                ])
                ->where('status',1);

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    if($request->filled('search'))
    {
        $products->where(function($q) use ($request){

            $q->where('name','like','%'.$request->search.'%')
              ->orWhere('sku','like','%'.$request->search.'%');

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Category Filter
    |--------------------------------------------------------------------------
    */

    if($request->filled('category'))
    {
        $category = Category::where('slug',$request->category)->first();

        if($category)
        {
            $products->where('category_id',$category->id);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SubCategory Filter
    |--------------------------------------------------------------------------
    */

    if($request->filled('subcategory'))
    {
        $subcategory = SubCategory::where('slug',$request->subcategory)->first();

        if($subcategory)
        {
            $products->where('sub_category_id',$subcategory->id);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Sorting
    |--------------------------------------------------------------------------
    */

    switch($request->sort)
    {
        case 'low-high':

            $products->orderBy('sale_price');

        break;

        case 'high-low':

            $products->orderByDesc('sale_price');

        break;

        case 'newest':

            $products->latest();

        break;

        default:

            $products->latest();

        break;
    }

    $products = $products->paginate(12)->withQueryString();

    return view('products',compact(

        'setting',

        'categories',

        'products'

    ));
}

    public function hijama()
    {
        return view('hijama');
    }

    public function blog()
    {
        return view('blog');
    }

    public function contact()
    {
        return view('contact');
    }
    public function appointment()
{
    return view('appointment');
}



public function category($slug)
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
        ->where('status',1)
        ->get();

    $category = Category::where('slug',$slug)->firstOrFail();

    $products = Product::where('category_id',$category->id)
        ->where('status',1)
        ->latest()
        ->paginate(12);

    return view('category', compact(
        'setting',
        'categories',
        'category',
        'products'
    ));
}

public function subcategory($categorySlug,$subCategorySlug)
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
        ->where('status',1)
        ->get();

    $category = Category::where('slug',$categorySlug)->firstOrFail();

    $subcategory = $category->subcategories()
        ->where('slug',$subCategorySlug)
        ->firstOrFail();

    $products = Product::where('sub_category_id',$subcategory->id)
        ->where('status',1)
        ->latest()
        ->paginate(12);

    return view('subcategory', compact(
        'setting',
        'categories',
        'category',
        'subcategory',
        'products'
    ));
}

public function product($slug)
{
    $setting = WebsiteSetting::first();

    $categories = Category::with('subcategories')
        ->where('status', 1)
        ->orderBy('id')
        ->get();

    $product = Product::with([
    'category',
    'subCategory',
    'images',
    'faqs',
    'reviews.user'
     ])
    ->where('slug', $slug)
    ->where('status', 1)
    ->firstOrFail();

    $relatedProducts = Product::with('images')
    ->where('category_id', $product->category_id)
    ->where('id', '!=', $product->id)
    ->where('status', 1)
    ->latest()
    ->take(4)
    ->get();

    return view('product-detail', compact(
        'setting',
        'categories',
        'product',
        'relatedProducts'
    ));

}
}