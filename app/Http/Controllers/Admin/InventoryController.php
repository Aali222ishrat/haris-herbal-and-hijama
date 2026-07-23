<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $query = Product::with(['category', 'subCategory']);

    // Search
    if ($request->filled('search')) {

        $query->where(function ($q) use ($request) {

            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('sku', 'like', '%' . $request->search . '%');

        });

    }

    $products = $query->latest()->paginate(10);

    // Dashboard Cards
    $totalProducts = Product::count();

    $inStock = Product::where('stock', '>', 10)->count();

    $lowStock = Product::whereBetween('stock', [1,10])->count();

    $outOfStock = Product::where('stock',0)->count();

    return view('admin.inventory.index', compact(

        'products',

        'totalProducts',

        'inStock',

        'lowStock',

        'outOfStock'

    ));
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
        //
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
    $product = Product::findOrFail($id);

    return view('admin.inventory.edit', compact('product'));
}

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, string $id)
{
    $request->validate([

        'operation' => 'required|in:add,remove',

        'quantity' => 'required|integer|min:1',

    ]);

    $product = Product::findOrFail($id);

    if($request->operation == 'add'){

        $product->stock += $request->quantity;

    }else{

        if($product->stock < $request->quantity){

            return back()->with(
                'error',
                'Cannot remove more stock than available.'
            );

        }

        $product->stock -= $request->quantity;

    }

    $product->save();

    return redirect()
        ->route('admin.inventory.index')
        ->with(
            'success',
            'Stock updated successfully.'
        );
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
