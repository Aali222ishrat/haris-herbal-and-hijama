<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $subcategories = SubCategory::with('category')
                        ->latest()
                        ->get();

    $categories = Category::where('status',1)
                    ->orderBy('name')
                    ->get();

    return view(
        'admin.subcategories.index',
        compact('subcategories','categories')
    );
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([

        'category_id' => 'required|exists:categories,id',

        'name' => 'required|max:255',

        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

    ]);

    $image = null;

    if ($request->hasFile('image')) {

        $image = time().'.'.$request->image->extension();

        $request->image->storeAs(
            'subcategories',
            $image,
            'public'
        );
    }

    SubCategory::create([

        'category_id' => $request->category_id,

        'name' => $request->name,

        'slug' => Str::slug($request->name),

        'image' => $image,

        'description' => $request->description,

        'status' => $request->status,

    ]);

    return redirect()
            ->route('admin.subcategories.index')
            ->with('success','Sub Category Added Successfully.');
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
    public function update(Request $request, SubCategory $subcategory)
{
    $request->validate([

        'category_id' => 'required|exists:categories,id',

        'name' => 'required|max:255',

        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

    ]);

    $image = $subcategory->image;

    if ($request->hasFile('image')) {

        if ($subcategory->image &&
            Storage::disk('public')->exists('subcategories/'.$subcategory->image))
        {
            Storage::disk('public')->delete('subcategories/'.$subcategory->image);
        }

        $image = time().'.'.$request->image->extension();

        $request->image->storeAs(
            'subcategories',
            $image,
            'public'
        );
    }

    $subcategory->update([

        'category_id' => $request->category_id,

        'name' => $request->name,

        'slug' => Str::slug($request->name),

        'image' => $image,

        'description' => $request->description,

        'status' => $request->status,

    ]);

    return redirect()
            ->route('admin.subcategories.index')
            ->with('success','Sub Category Updated Successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(SubCategory $subcategory)
{

    if ($subcategory->image &&
        Storage::disk('public')->exists('subcategories/'.$subcategory->image))
    {
        Storage::disk('public')->delete(
            'subcategories/'.$subcategory->image
        );
    }

    $subcategory->delete();

    return redirect()
            ->route('admin.subcategories.index')
            ->with('success','Sub Category Deleted Successfully.');

}
}
