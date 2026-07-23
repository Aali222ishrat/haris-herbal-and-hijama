@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>{{ $category->name }}</h2>
            <p class="text-muted">
                {{ $products->total() }} Products Found
            </p>
        </div>

    </div>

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