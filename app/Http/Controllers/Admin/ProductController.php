<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $query = Product::with([
        'category',
        'subCategory',
        'images'
    ])
    ->withCount('reviews')
    ->withAvg('reviews', 'rating');

    // Search
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%");

        });
    }

    // Category
    if ($request->filled('category_id')) {

        $query->where('category_id', $request->category_id);

    }

    // Sub Category
    if ($request->filled('sub_category_id')) {

        $query->where('sub_category_id', $request->sub_category_id);

    }

    // Status
    if ($request->filled('status')) {

        $query->where('status', $request->status);

    }

    // Featured
    if ($request->filled('featured')) {

        $query->where('featured', $request->featured);

    }

    // New Arrival
    if ($request->filled('new_arrival')) {

        $query->where('new_arrival', $request->new_arrival);

    }

    // Best Seller
    if ($request->filled('best_seller')) {

        $query->where('best_seller', $request->best_seller);

    }

    // Trending
    if ($request->filled('trending')) {

        $query->where('trending', $request->trending);

    }

    $products = $query->latest()->get();

    $categories = Category::where('status',1)
                    ->orderBy('name')
                    ->get();

    return view('admin.products.index', compact(
        'products',
        'categories'
    ));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([

        'category_id'      => 'required|exists:categories,id',

        'sub_category_id'  => 'required|exists:sub_categories,id',

        'name'             => 'required|max:255',

       

        'thumbnail'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'regular_price'    => 'required|numeric',

        'sale_price'       => 'nullable|numeric',

        'stock'            => 'required|integer',

        'featured' => 'required|boolean',

'new_arrival' => 'required|boolean',

'best_seller' => 'required|boolean',

'trending' => 'required|boolean',

'status' => 'required|boolean',

'gallery' => 'nullable|array',

'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

    ]);

    $thumbnail = null;

    if ($request->hasFile('thumbnail')) {

        $thumbnail = time().'.'.$request->thumbnail->extension();

        $request->thumbnail->storeAs(
            'products',
            $thumbnail,
            'public'
        );
    }

   // Category
$category = Category::findOrFail($request->category_id);

// Category Prefix
$prefix = strtoupper(substr(
    preg_replace('/[^A-Za-z]/', '', $category->name),
    0,
    3
));

// Last SKU
$lastProduct = Product::where('sku', 'like', 'HH-'.$prefix.'-%')
                ->latest('id')
                ->first();

if ($lastProduct) {

    $lastNumber = (int) substr($lastProduct->sku, -5);

    $nextNumber = $lastNumber + 1;

} else {

    $nextNumber = 1;

}

$sku = 'HH-' . $prefix . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

    $product = Product::create([

        'category_id'       => $request->category_id,

        'sub_category_id'   => $request->sub_category_id,

        'name'              => $request->name,

        'slug'              => Str::slug($request->name),

        'sku' => $sku,

        'thumbnail'         => $thumbnail,

        'short_description' => $request->short_description,

        'description'       => $request->description,

        'regular_price'     => $request->regular_price,
      

        'sale_price'        => $request->sale_price,

        'stock'             => $request->stock,

        'featured'          => $request->featured,

        'new_arrival'   => $request->new_arrival,

'best_seller'   => $request->best_seller,

'trending'      => $request->trending,


        'status'            => $request->status,

        'brand'       => $request->brand,

'weight'      => $request->weight,

'made_in'     => $request->made_in,

'expiry'      => $request->expiry,

'how_to_use'  => $request->how_to_use,

'benefits'    => $request->benefits,

    ]);

    if($request->hasFile('gallery')){

    foreach($request->file('gallery') as $image){

        $imageName = time().'_'.uniqid().'.'.$image->extension();

        $image->storeAs(
            'products/gallery',
            $imageName,
            'public'
        );

        ProductImage::create([

            'product_id' => $product->id,

            'image' => $imageName,

        ]);

    }

}

    return redirect()
            ->route('admin.products.index')
            ->with('success','Product Added Successfully.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Product $product)
{

$request->validate([

'category_id'=>'required',

'sub_category_id'=>'required',

'name'=>'required',

'sku' => 'nullable',

'regular_price'=>'required',



'stock'=>'required'

]);

$product->category_id=$request->category_id;

$product->sub_category_id=$request->sub_category_id;

$product->name=$request->name;

$product->slug=Str::slug($request->name);

$product->sku=$request->sku;

$product->short_description=$request->short_description;

$product->description=$request->description;

$product->regular_price=$request->regular_price;


$product->sale_price=$request->sale_price;

$product->stock=$request->stock;

$product->featured=$request->featured;

$product->new_arrival=$request->new_arrival;

$product->best_seller=$request->best_seller;

$product->trending=$request->trending;

$product->status=$request->status;

$product->brand = $request->brand;

$product->weight = $request->weight;

$product->made_in = $request->made_in;

$product->expiry = $request->expiry;

$product->how_to_use = $request->how_to_use;

$product->benefits = $request->benefits;

if($request->hasFile('thumbnail')){

if($product->thumbnail){

Storage::disk('public')->delete('products/'.$product->thumbnail);

}

$image=time().'.'.$request->thumbnail->extension();

$request->thumbnail->storeAs('products',$image,'public');

$product->thumbnail=$image;

}

$product->save();

return back()->with('success','Product Updated Successfully.');

}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
{

    if($product->thumbnail){

        Storage::disk('public')
            ->delete('products/'.$product->thumbnail);

    }

    $product->delete();

    return back()->with(

        'success',

        'Product Deleted Successfully.'

    );

}

    public function getSubCategories($category)
{
    $subcategories = SubCategory::where('category_id', $category)
                    ->where('status',1)
                    ->orderBy('name')
                    ->get();

    return response()->json($subcategories);
}
public function deleteGallery(ProductImage $image)
{

    Storage::disk('public')
            ->delete('products/gallery/'.$image->image);

    $image->delete();

    return back()->with(
        'success',
        'Gallery Image Deleted Successfully.'
    );

}

public function gallery(Product $product)
{
    return response()->json(
        $product->images
    );
}
}