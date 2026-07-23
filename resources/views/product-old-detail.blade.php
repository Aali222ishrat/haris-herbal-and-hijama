@extends('layouts.app')

@section('title', $product->name)

@section('content')


<!-- ===========================
     PRODUCT DETAIL PAGE
=========================== -->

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


        <!-- Product Row -->

        <div class="row">


            <!-- Gallery -->

            <div class="col-lg-6">

                <div class="product-gallery d-flex">

                    {{-- Left Thumbnails --}}
                    <div class="thumbnail-images me-3">

                        @foreach($product->images as $image)

                        <img src="{{ asset('storage/products/gallery/'.$image->image) }}" class="thumb-image"
                            onclick="changeImage(this)" alt="">

                        @endforeach

                    </div>

                    {{-- Main Image --}}
                    <div class="main-image shadow-sm rounded flex-grow-1">

                        @php
                        $mainImage = $product->images->first();
                        @endphp

                        @if($mainImage)

                        <img id="mainProductImage" src="{{ asset('storage/products/gallery/'.$mainImage->image) }}"
                            alt="{{ $product->name }}">

                        @else

                        <img id="mainProductImage" src="https://placehold.co/600x600?text=No+Image">

                        @endif

                    </div>

                </div>

            </div>


            <!-- Product Info -->

            <div class="col-lg-6">

                <div class="product-info">

                    <!-- Category -->
                    <span class="product-category">
                        {{ strtoupper($product->category->name ?? '') }}
                    </span>

                    <!-- Product Name -->
                    <h2 class="product-title mt-2">
                        {{ $product->name }}
                    </h2>

                    <!-- Rating -->
                    <div class="product-rating mb-3">

                        @for($i=1;$i<=5;$i++) @if($i <=round($product->rating))
                            <i class="fas fa-star text-warning"></i>
                            @else
                            <i class="far fa-star text-warning"></i>
                            @endif
                            @endfor

                            <span class="ms-2">
                                ({{ $product->reviews }} Reviews)
                            </span>

                    </div>

                    <!-- Price -->

                    <div class="product-price mb-4">

                        @if($product->sale_price)

                        <span class="sale-price">
                            PKR {{ number_format($product->sale_price) }}
                        </span>

                        <span class="regular-price">
                            PKR {{ number_format($product->regular_price) }}
                        </span>

                        @else

                        <span class="sale-price">
                            PKR {{ number_format($product->regular_price) }}
                        </span>

                        @endif

                    </div>

                    <!-- Short Description -->

                    <p class="product-short-desc">

                        {{ $product->short_description }}

                    </p>

                    <!-- Features -->

                    <ul class="product-features">

                        <li><i class="fas fa-check-circle"></i> 100% Herbal Ingredients</li>

                        <li><i class="fas fa-check-circle"></i> Chemical Free Formula</li>

                        <li><i class="fas fa-check-circle"></i> Premium Quality</li>

                        <li><i class="fas fa-check-circle"></i> Suitable For Daily Use</li>

                    </ul>

                    <!-- Stock -->

                    <div class="stock-status mt-4">

                        @if($product->stock > 0)

                        <span class="badge bg-success px-3 py-2">
                            In Stock ({{ $product->stock }})
                        </span>

                        @else

                        <span class="badge bg-danger px-3 py-2">
                            Out Of Stock
                        </span>

                        @endif

                        <!-- Size -->

                        <div class="product-size mt-4">

                            <label class="fw-bold d-block mb-3">Size :</label>

                            <button class="size-btn active">100ml</button>

                            <button class="size-btn">250ml</button>

                        </div>

                        <!-- Quantity -->

                        <div class="product-quantity mt-4">

                            <label class="fw-bold d-block mb-3">Quantity :</label>

                            <div class="qty-box">

                                <button type="button" onclick="decreaseQty()">-</button>

                                <input type="text" value="1" id="qty" readonly>

                                <button type="button" onclick="increaseQty()">+</button>

                            </div>

                        </div>

                        <!-- Buttons -->

                        <div class="product-buttons mt-4">

                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Add To Cart
                            </button>

                            <button class="btn-buy">
                                Buy Now
                            </button>

                        </div>

                        <!-- Bottom Links -->

                        <div class="product-links mt-4">

                            <a href="#"><i class="far fa-heart"></i> Wishlist</a>

                            <a href="#"><i class="fas fa-random"></i> Compare</a>

                            <a href="#"><i class="fas fa-share-alt"></i> Share</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!--====================================
        PRODUCT TABS
=====================================-->

<!-- ==========================================
PRODUCT DESCRIPTION TABS
=========================================== -->

<section class="product-tabs-section py-5">

    <div class="container">

        <ul class="nav product-tabs mb-4" id="productTabs">

            <li class="nav-item">
                <button class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#description">
                    Description
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#howtouse">
                    How To Use
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#reviews">
                    Reviews ({{ $product->reviews ?? 0 }})
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#faq">
                    FAQs
                </button>
            </li>

        </ul>


        <div class="tab-content">

            <!-- DESCRIPTION -->

            <div class="tab-pane fade show active"
                id="description">

                <div class="row align-items-center">

                    <div class="col-lg-6">

                        <p class="mb-4">

                            {!! nl2br(e($product->description)) !!}

                        </p>

                       <div class="product-description">

    {!! nl2br(e($product->description)) !!}

</div>

                    </div>


                    <div class="col-lg-6 text-center">

                        @if($product->images->first())

                        <img
                            src="{{ asset('storage/products/gallery/'.$product->images->first()->image) }}"
                            class="img-fluid description-image">

                        @endif

                    </div>

                </div>

            </div>


            <!-- HOW TO USE -->

            <div class="product-how-use">

    {!! nl2br(e($product->how_to_use)) !!}

</div>


            <!-- REVIEWS -->

            <div class="tab-pane fade"
                id="reviews">

                <h5>Customer Reviews</h5>

                <p>
                    Reviews section will appear here.
                </p>

            </div>


            <!-- FAQ -->

            <div class="tab-pane fade"
                id="faq">

                <h5>Frequently Asked Questions</h5>

                <p>
                    FAQ section will come here.
                </p>

            </div>

        </div>

    </div>

</section>

<!--==============================
        RELATED PRODUCTS
===============================-->

<!--====================================
        CUSTOMER REVIEWS
=====================================-->

<section class="customer-reviews py-5">

    <div class="container">

        <div class="review-header">

            <h2>
                Customer Reviews
                <span>({{ $product->reviews ?? 0 }})</span>
            </h2>

            @if(auth()->check())

            <button class="write-review-btn" data-bs-toggle="modal" data-bs-target="#reviewModal">

                Write Review

            </button>

            @else

            <a href="{{ route('login') }}" class="write-review-btn text-decoration-none">

                Login to Review

            </a>

            @endif

        </div>


        <div class="row mt-4">

            <!-- Left Rating Box -->

            <div class="col-lg-4">

                <div class="rating-summary">

                    <div class="overall-rating">

                        {{ number_format($product->rating ?? 5,1) }}

                    </div>

                    <div class="stars">

                        @for($i=1;$i<=5;$i++) @if($i <=round($product->rating))

                            <i class="fas fa-star"></i>

                            @else

                            <i class="far fa-star"></i>

                            @endif

                            @endfor

                    </div>

                    <p>

                        Based on
                        {{ $product->reviews }}
                        reviews

                    </p>

                </div>

            </div>

            <!-- Rating Bars -->

            <div class="col-lg-8">

                <div class="rating-bars">

                    <div class="rating-row">

                        <span>5 ★</span>

                        <div class="progress">

                            <div class="progress-bar" style="width:90%"></div>

                        </div>

                        <strong>98</strong>

                    </div>

                    <div class="rating-row">

                        <span>4 ★</span>

                        <div class="progress">

                            <div class="progress-bar" style="width:50%"></div>

                        </div>

                        <strong>22</strong>

                    </div>

                    <div class="rating-row">

                        <span>3 ★</span>

                        <div class="progress">

                            <div class="progress-bar" style="width:20%"></div>

                        </div>

                        <strong>6</strong>

                    </div>

                    <div class="rating-row">

                        <span>2 ★</span>

                        <div class="progress">

                            <div class="progress-bar" style="width:8%"></div>

                        </div>

                        <strong>1</strong>

                    </div>

                    <div class="rating-row">

                        <span>1 ★</span>

                        <div class="progress">

                            <div class="progress-bar" style="width:5%"></div>

                        </div>

                        <strong>1</strong>

                    </div>

                </div>

            </div>

        </div>

        <!--==============================
        REVIEW CARDS
===============================-->

        <div class="row mt-5">

            <!-- Review Card 1 -->

            <div class="col-lg-4 col-md-6 mb-4">

                <div class="review-card">

                    <div class="review-user">

                        <img src="{{ asset('assets/images/user.png') }}" alt="">

                        <div>

                            <h5>Ayesha Khan</h5>

                            <span>
                                <i class="fas fa-check-circle"></i>
                                Verified Buyer
                            </span>

                        </div>

                    </div>

                    <div class="review-stars mt-3">

                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>

                    </div>

                    <p class="mt-3">

                        Both acha shampoo hai.
                        Hair boht soft aur smooth ho gaye.
                        Recommended!

                    </p>

                    <div class="review-footer">

                        <span>
                            <i class="far fa-thumbs-up"></i>
                            12
                        </span>

                    </div>

                </div>

            </div>

            <!-- Review Card 2 -->

            <div class="col-lg-4 col-md-6 mb-4">

                <div class="review-card">

                    <div class="review-user">

                        <img src="{{ asset('assets/images/user.png') }}" alt="">

                        <div>

                            <h5>Hina Fatima</h5>

                            <span>

                                <i class="fas fa-check-circle"></i>

                                Verified Buyer

                            </span>

                        </div>

                    </div>

                    <div class="review-stars mt-3">

                        ⭐⭐⭐⭐⭐

                    </div>

                    <p class="mt-3">

                        Best herbal shampoo.
                        Smell bhi boht achi hai.

                    </p>

                    <div class="review-footer">

                        <span>

                            <i class="far fa-thumbs-up"></i>

                            8

                        </span>

                    </div>

                </div>

            </div>

            <!-- Review Card 3 -->

            <div class="col-lg-4 col-md-6 mb-4">

                <div class="review-card">

                    <div class="review-user">

                        <img src="{{ asset('assets/images/user.png') }}" alt="">

                        <div>

                            <h5>Sana Malik</h5>

                            <span>

                                <i class="fas fa-check-circle"></i>

                                Verified Buyer

                            </span>

                        </div>

                    </div>

                    <div class="review-stars mt-3">

                        ⭐⭐⭐⭐☆

                    </div>

                    <p class="mt-3">

                        Original product mila.
                        Delivery bhi fast thi.

                    </p>

                    <div class="review-footer">

                        <span>

                            <i class="far fa-thumbs-up"></i>

                            6

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="related-products py-5">

    <div class="container">

        <div class="section-title mb-4">

            <h2>You May Also Like</h2>

            <p>Related products from the same category.</p>

        </div>

        <div class="row">

            @foreach($relatedProducts as $item)

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="related-card">

                    <a href="{{ route('product.show',$item->slug) }}">

                        @php
                        $img = $item->images->first();
                        @endphp

                        @if($img)

                        <img src="{{ asset('storage/products/gallery/'.$img->image) }}" class="img-fluid">

                        @else

                        <img src="https://placehold.co/400x400" class="img-fluid">

                        @endif

                    </a>

                    <div class="p-3">

                        <h5>{{ $item->name }}</h5>

                        <h6 class="text-success">

                            PKR {{ number_format($item->sale_price ?: $item->regular_price) }}

                        </h6>

                        <a href="{{ route('product.show',$item->slug) }}" class="btn btn-success w-100 mt-2">

                            View Product

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<script>
function changeImage(image) {

    document.getElementById('mainProductImage').src = image.src;

}



function increaseQty() {

    let qty = document.getElementById('qty');

    qty.value = parseInt(qty.value) + 1;

}

function decreaseQty() {

    let qty = document.getElementById('qty');

    if (parseInt(qty.value) > 1) {

        qty.value = parseInt(qty.value) - 1;

    }

}
</script>

<div class="modal fade" id="reviewModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5>Write Review</h5>

                <button class="btn-close" data-bs-dismiss="modal">
                </button>

            </div>

            <form action="{{ route('review.store') }}" method="POST">

                @csrf

                <div class="modal-body">

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="mb-3">

                        <label>Rating</label>

                        <select name="rating" class="form-control">

                            <option value="5">★★★★★</option>

                            <option value="4">★★★★☆</option>

                            <option value="3">★★★☆☆</option>

                            <option value="2">★★☆☆☆</option>

                            <option value="1">★☆☆☆☆</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Your Review</label>

                        <textarea name="review" rows="5" class="form-control"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">

                        Submit Review

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection