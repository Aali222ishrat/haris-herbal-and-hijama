<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $categories = Category::latest()->get();

    return view('admin.categories.index', compact('categories'));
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

        'name' => 'required|string|max:255|unique:categories,name',

        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'description' => 'nullable',

        'status' => 'required'

    ]);


    $imageName = null;

    if ($request->hasFile('image')) {

        $imageName = time() . '.' . $request->image->extension();

        $request->image->storeAs(
            'categories',
            $imageName,
            'public'
        );
    }


    Category::create([

        'name' => $request->name,

        'slug' => Str::slug($request->name),

        'image' => $imageName,

        'description' => $request->description,

        'status' => $request->status,

    ]);


    return redirect()
            ->route('admin.categories.index')
            ->with('success','Category Added Successfully.');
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
    public function update(Request $request, Category $category)
{

    $request->validate([

        'name'=>'required|max:255|unique:categories,name,'.$category->id,

        'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

    ]);


    $image=$category->image;


    if($request->hasFile('image')){

        if($category->image &&
           Storage::disk('public')->exists('categories/'.$category->image))
        {
            Storage::disk('public')->delete('categories/'.$category->image);
        }

        $image=time().'.'.$request->image->extension();

        $request->image->storeAs(
            'categories',
            $image,
            'public'
        );

    }


    $category->update([

        'name'=>$request->name,

        'slug'=>Str::slug($request->name),

        'image'=>$image,

        'description'=>$request->description,

        'status'=>$request->status,

    ]);


    return redirect()
        ->route('admin.categories.index')
        ->with('success','Category Updated Successfully.');

}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Category $category)
{

    if($category->image &&
        Storage::disk('public')->exists('categories/'.$category->image))
    {

        Storage::disk('public')->delete(
            'categories/'.$category->image
        );

    }

    $category->delete();

    return redirect()
            ->route('admin.categories.index')
            ->with('success','Category Deleted Successfully.');

}
}
