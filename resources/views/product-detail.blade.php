@extends('layouts.app')

@section('title', $product->name)

@section('content')

<!-- =====================================
PRODUCT DETAIL PAGE
====================================== -->

<section class="product-detail py-5">

    <div class="container">

        <!-- Breadcrumb -->

        <nav class="mb-4">

            <ol class="breadcrumb bg-transparent p-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="#">
                        {{ $product->category->name ?? 'Category' }}
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    {{ $product->name }}
                </li>

            </ol>

        </nav>

        <div class="row">

            {{-- Left Gallery --}}
            @include('product.gallery')

            {{-- Right Product Info --}}
            @include('product.product-info')

        </div>

    </div>

</section>

{{-- Product Tabs --}}
@include('product.tabs')

{{-- Customer Reviews --}}
@include('product.reviews')

{{-- Related Products --}}
@include('product.related-products')

{{-- Review Modal --}}
@include('product.review-modal')

@endsection