@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2>

        {{ $subcategory->name }}

    </h2>

    <div class="row g-4">

        @forelse($products as $product)

        @include('partials.product-card')

        @empty

        <div class="col-12">
            <div class="alert alert-warning">
                No Products Found
            </div>
        </div>

        @endforelse

    </div>

    <div class="mt-5">
        {{ $products->links() }}
    </div>



</div>

@endsection