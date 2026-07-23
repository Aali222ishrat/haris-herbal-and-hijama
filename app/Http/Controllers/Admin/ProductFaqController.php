<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductFaq;

class ProductFaqController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        $faqs = ProductFaq::with('product')
                    ->latest()
                    ->paginate(20);

        return view('admin.product-faqs.index', compact(
            'products',
            'faqs'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'=>'required|exists:products,id',
            'question'=>'required|max:255',
            'answer'=>'required',
            'status'=>'required'
        ]);

        ProductFaq::create([

            'product_id'=>$request->product_id,

            'question'=>$request->question,

            'answer'=>$request->answer,

            'status'=>$request->status,

            'sort_order'=>0

        ]);

        return back()->with('success','FAQ Added Successfully.');
    }

    public function update(Request $request, ProductFaq $product_faq)
    {
        $request->validate([
            'product_id'=>'required',
            'question'=>'required',
            'answer'=>'required'
        ]);

        $product_faq->update([

            'product_id'=>$request->product_id,

            'question'=>$request->question,

            'answer'=>$request->answer,

            'status'=>$request->status

        ]);

        return back()->with('success','FAQ Updated Successfully.');
    }

    public function destroy(ProductFaq $product_faq)
    {
        $product_faq->delete();

        return back()->with('success','FAQ Deleted Successfully.');
    }
}