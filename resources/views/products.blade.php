@extends('layouts.app')

@section('content')

<style>
/*==================================================
    PRODUCTS PAGE
    Haris Herbal - Modern UI
==================================================*/

:root {
    --hh-primary: #1f6b45;
    --hh-primary-dark: #164d33;
    --hh-gold: #c9a227;
    --hh-bg: #f8faf8;
    --hh-text: #2c2c2c;
    --hh-muted: #6c757d;
    --hh-border: #e9ecef;
    --hh-shadow: 0 15px 35px rgba(0, 0, 0, .08);
    --hh-radius: 18px;
    --transition: .35s ease;
}

body {
    overflow-x: hidden;
    background: #fff;
}

/*=================================
        PAGE HEADER
=================================*/

.products-header {
    background:linear-gradient(rgba(20, 65, 42, .88), rgba(20, 65, 42, .88)),
    url('{{ asset("assets/images/breadcrumb.jpg") }}') center/cover;
    color: #fff;
    padding: 90px 0;
    position: relative;
}

.products-header h1 {
    font-size: 46px;
    font-weight: 800;
    margin-bottom: 15px;
}

.products-header p {
    max-width: 650px;
    margin: auto;
    color: rgba(255, 255, 255, .85);
    font-size: 17px;
}

.products-header .breadcrumb {
    justify-content: center;
    margin-top: 30px;
    margin-bottom: 0;
}

.products-header .breadcrumb-item a {
    color: #fff;
    text-decoration: none;
}

.products-header .breadcrumb-item.active {
    color: var(--hh-gold);
}

.products-header .breadcrumb-item+.breadcrumb-item::before {
    color: #fff;
}

/*=================================
        MAIN SECTION
=================================*/

.products-section {
    padding: 80px 0;
    background: var(--hh-bg);
}

/*=================================
        COMMON CARD
=================================*/

.hh-card {
    background: #fff;
    border-radius: var(--hh-radius);
    box-shadow: var(--hh-shadow);
    padding: 28px;
    margin-bottom: 30px;
    border: 1px solid #f2f2f2;
    width: 100%;

    overflow: hidden;
}

.hh-card-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--hh-primary-dark);
    margin-bottom: 22px;
    position: relative;
    padding-bottom: 12px;
}

.hh-card-title::after {
    content: "";
    width: 55px;
    height: 3px;
    background: var(--hh-gold);
    position: absolute;
    left: 0;
    bottom: 0;
    border-radius: 50px;
}

/*=================================
        FORM
=================================*/

.hh-form {
    height: 52px;
    border-radius: 12px;
    border: 1px solid var(--hh-border);
    box-shadow: none;
}

.hh-form:focus {
    border-color: var(--hh-primary);
    box-shadow: 0 0 0 .15rem rgba(31, 107, 69, .15);
}

/*=================================
        BUTTON
=================================*/

.btn-hh {
    background: linear-gradient(135deg, var(--hh-gold), #9c7d1d);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 12px 24px;
    font-weight: 600;
    transition: var(--transition);
}

.btn-hh:hover {
    color: #fff;
    transform: translateY(-3px);
}

/*=================================
        RESPONSIVE
=================================*/

@media(max-width:991px) {

    .products-header {
        padding: 70px 0;
    }

    .products-header h1 {
        font-size: 36px;
    }

}

@media(max-width:576px) {

    .products-header h1 {
        font-size: 28px;
    }

    .products-section {
        padding: 60px 0;
    }

}

/*=================================
        CATEGORY LIST
=================================*/

.category-list {

    margin: 0;
    padding: 0;
    list-style: none;

}

.category-list li {

    margin-bottom: 12px;

}

.category-list li:last-child {

    margin-bottom: 0;

}

.category-list a {

    display: flex;
    justify-content: space-between;
    align-items: center;

    text-decoration: none;

    color: var(--hh-text);

    padding: 12px 15px;

    border-radius: 12px;

    transition: var(--transition);

    background: #fafafa;

}

.category-list a:hover {

    background: var(--hh-primary);

    color: #fff;

    transform: translateX(5px);

}

.category-list .count {

    background: var(--hh-gold);

    color: #fff;

    padding: 4px 10px;

    border-radius: 30px;

    font-size: 12px;

    font-weight: 700;

}

/*=================================
        FEATURES
=================================*/

.feature-item {

    display: flex;

    align-items: flex-start;

    gap: 15px;

    margin-bottom: 22px;

}

.feature-item i {

    width: 50px;

    height: 50px;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background: rgba(31, 107, 69, .1);

    color: var(--hh-primary);

    font-size: 20px;

    flex-shrink: 0;

}

.feature-item h6 {

    margin-bottom: 4px;

    font-weight: 700;

    color: var(--hh-primary-dark);

}

.feature-item small {

    color: var(--hh-muted);

    line-height: 1.6;

}

/*=================================
        PRODUCTS AREA
=================================*/

.products-toolbar {

    background: #fff;

    border-radius: 18px;

    padding: 25px 30px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 30px;

    box-shadow: var(--hh-shadow);

}

.toolbar-title {

    font-size: 30px;

    font-weight: 700;

    color: var(--hh-primary-dark);

    margin-bottom: 8px;

}

.toolbar-text {

    margin: 0;

    color: var(--hh-muted);

}

.products-toolbar .hh-form {

    width: 220px;

}

/*=================================
        EMPTY PRODUCTS
=================================*/

.empty-products {

    background: #fff;

    padding: 70px 30px;

    border-radius: 20px;

    text-align: center;

    box-shadow: var(--hh-shadow);

}

.empty-products i {

    font-size: 65px;

    color: var(--hh-primary);

    margin-bottom: 20px;

}

.empty-products h4 {

    font-weight: 700;

    margin-bottom: 15px;

}

.empty-products p {

    color: var(--hh-muted);

    max-width: 500px;

    margin: auto;

}

/*=================================
        PAGINATION
=================================*/

.pagination {

    gap: 8px;

}

.page-link {

    width: 45px;

    height: 45px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 12px !important;

    border: none;

    color: var(--hh-primary);

    font-weight: 600;

    box-shadow: 0 8px 18px rgba(0, 0, 0, .05);

}

.page-item.active .page-link {

    background: var(--hh-primary);

    color: #fff;

}

/*=================================
        RESPONSIVE
=================================*/

@media(max-width:991px) {

    .products-toolbar {

        flex-direction: column;

        align-items: flex-start;

        gap: 20px;

    }

    .products-toolbar .hh-form {

        width: 100%;

    }

    .toolbar-title {

        font-size: 24px;

    }

}

/*====================================
        PRODUCT CARD
====================================*/

.product-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
    transition: .35s;
    height: 100%;
    display: flex;
    flex-direction: column;
    width: 100%;
}

.product-card:hover {

    transform: translateY(-10px);

    box-shadow: 0 20px 45px rgba(0, 0, 0, .15);

}

.product-image-wrapper {
    position: relative;
    width: 100%;
    height: 240px;
    overflow: hidden;
    background: #f8f8f8;

}


.product-image-wrapper img {

    width: 100%;
    height: 100%;
    object-fit: cover;

}

.product-card:hover img {

    transform: scale(1.08);

}

/* Badge */

.product-badge {

    position: absolute;

    top: 15px;

    left: 15px;

    background: linear-gradient(135deg, var(--hh-gold), #9d7b17);

    color: #fff;

    padding: 7px 15px;

    border-radius: 30px;

    font-size: 12px;

    font-weight: 700;

    z-index: 5;

}

/* Body */

.product-body {

    padding: 20px;

    display: flex;

    flex-direction: column;

    flex: 1;

}

.product-category {

    color: var(--hh-primary);

    font-size: 14px;

    font-weight: 600;

    margin-bottom: 8px;

}

.product-title {
    font-size: 22px;
    font-weight: 700;
    line-height: 1.4;
    margin: 12px 0;
    min-height: 60px;

}

.product-title a {

    color: #222;

    text-decoration: none;

}

.product-title a:hover {

    color: var(--hh-primary);

}

.product-rating {

    color: #FFC107;

    margin-bottom: 18px;

    font-size: 14px;

}

.product-price {

    margin-bottom: 20px;

}

.sale-price {

    font-size: 32px;
    font-weight: 700;
    color: var(--hh-primary);
}

.old-price {

    color: #999;

    margin-left: 10px;

    text-decoration: line-through;

    font-size: 16px;

}

.product-actions {

    margin-top: auto;

}

.product-actions .btn {

    border-radius: 12px;

    padding: 13px;

    font-weight: 600;

}

/*=========================================
        ACTIVE CATEGORY
=========================================*/

.category-list a.active-category {

    background: var(--hh-primary);

    color: #fff;

}

.category-list a.active-category .count {

    background: #fff;

    color: var(--hh-primary);

}

/*=========================================
        PRODUCT IMAGE
=========================================*/

.product-image-wrapper {

    display: flex;

    align-items: center;

    justify-content: center;

}

.product-image-wrapper img {

    display: block;

}

/*=========================================
        BUTTON
=========================================*/

.btn-hh {

    letter-spacing: .3px;

    font-weight: 600;

}

/*=========================================
        CARD BORDER
=========================================*/

.product-card {

    border: 1px solid rgba(0, 0, 0, .05);

}

/*=========================================
        SMOOTH HOVER
=========================================*/

.product-card,
.category-list a,
.btn-hh {

    transition: all .35s ease;

}

/*=========================================
        MOBILE
=========================================*/

@media(max-width:767px) {

    .products-header {

        padding: 60px 0;

    }

    .products-header h1 {

        font-size: 30px;

    }

    .toolbar-title {

        font-size: 22px;

    }

    .product-title {

        min-height: auto;

    }

    .product-image-wrapper {

        height: 230px;

    }

    .hh-card {

        padding: 22px;

    }

}

.row {
    align-items: flex-start;
}

.products-section {
    overflow: hidden;
}
</style>

<!-- =======================================
            PAGE HEADER
======================================== -->

<section class="products-header">

    <div class="container text-center">

        <h1>
            Our Herbal Products
        </h1>

        <p>
            Discover premium herbal medicines, skincare, haircare and
            healthcare products prepared with natural ingredients for a
            healthier lifestyle.
        </p>

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">

                    <a href="{{ route('home') }}">
                        Home
                    </a>

                </li>

                <li class="breadcrumb-item active">

                    Products

                </li>

            </ol>

        </nav>

    </div>

</section>

<!-- =======================================
            PRODUCTS SECTION
======================================== -->

<section class="products-section">

    <div class="container">

        <div class="row g-4">

            <!-- Sidebar Start -->

            <div class="col-lg-3">



                <div class="hh-card">

                    <h4 class="hh-card-title">
                        Search Products
                    </h4>

                    <form action="{{ route('products') }}" method="GET">

                        @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif

                        <div class="input-group">

                            <input type="text" class="form-control hh-form" name="search"
                                value="{{ request('search') }}" placeholder="Search herbal products...">

                            <button class="btn btn-hh" type="submit">

                                <i class="fa-solid fa-magnifying-glass"></i>

                            </button>

                        </div>

                    </form>

                </div>



                <div class="hh-card">

                    <h4 class="hh-card-title">

                        Categories

                    </h4>

                    <ul class="category-list">

                        <li>

                            <a href="{{ route('products') }}"
                                class="{{ request('category') ? '' : 'active-category' }}">

                                <span>

                                    All Products

                                </span>

                                <span class="count">

                                    {{ \App\Models\Product::where('status',1)->count() }}

                                </span>

                            </a>

                        </li>

                        @foreach($categories as $category)

                        <li>

                            <a href="{{ route('products',['category'=>$category->slug]) }}"
                                class="{{ request('category') == $category->slug ? 'active-category' : '' }}">

                                <span>

                                    {{ $category->name }}

                                </span>

                                <span class="count">

                                    {{ $category->products()->where('status',1)->count() }}

                                </span>

                            </a>

                        </li>

                        @endforeach

                    </ul>

                </div>





                <div class="hh-card">

                    <h4 class="hh-card-title">

                        Why Choose Us

                    </h4>

                    <div class="feature-item">

                        <i class="fa-solid fa-leaf"></i>

                        <div>

                            <h6>100% Herbal</h6>

                            <small>Natural ingredients with trusted quality.</small>

                        </div>

                    </div>

                    <div class="feature-item">

                        <i class="fa-solid fa-award"></i>

                        <div>

                            <h6>Premium Quality</h6>

                            <small>Manufactured with high quality standards.</small>

                        </div>

                    </div>

                    <div class="feature-item">

                        <i class="fa-solid fa-truck-fast"></i>

                        <div>

                            <h6>Fast Delivery</h6>

                            <small>Quick delivery across Pakistan.</small>

                        </div>

                    </div>

                    <div class="feature-item mb-0">

                        <i class="fa-solid fa-headset"></i>

                        <div>

                            <h6>Support</h6>

                            <small>Friendly customer support team.</small>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Product Area Start -->

            <div class="col-lg-9">

                <div class="products-content">

                    <!-- Top Bar -->

                    <div class="products-toolbar">

                        <div>

                            <h3 class="toolbar-title">

                                @if(request('category'))

                                {{ ucfirst(str_replace('-',' ',request('category'))) }}

                                @else

                                All Herbal Products

                                @endif

                            </h3>

                            <p class="toolbar-text">

                                Showing

                                <strong>{{ $products->firstItem() ?? 0 }}</strong>

                                -

                                <strong>{{ $products->lastItem() ?? 0 }}</strong>

                                of

                                <strong>{{ $products->total() }}</strong>

                                Products

                            </p>

                        </div>

                        <form action="{{ route('products') }}" method="GET">

                            @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif

                            @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif

                            <select class="form-select hh-form" name="sort" onchange="this.form.submit()">

                                <option value="">Sort Products</option>

                                <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>
                                    Newest
                                </option>

                                <option value="low-high" {{ request('sort')=='low-high' ? 'selected' : '' }}>
                                    Price Low → High
                                </option>

                                <option value="high-low" {{ request('sort')=='high-low' ? 'selected' : '' }}>
                                    Price High → Low
                                </option>

                            </select>

                        </form>

                    </div>

                    <!-- Products Grid -->

                    <div class="row g-4">

                        @forelse($products as $product)



                        <div class="col-md-6 col-lg-4">

                            <div class="product-card">

                                <!-- Product Image -->

                                <div class="product-image-wrapper">

                                    @if($product->sale_price && $product->sale_price < $product->regular_price)

                                        <span class="product-badge">

                                            Sale

                                        </span>

                                        @elseif($product->new_arrival)

                                        <span class="product-badge">

                                            New

                                        </span>

                                        @elseif($product->best_seller)

                                        <span class="product-badge">

                                            Best Seller

                                        </span>

                                        @endif

                                        <a href="{{ route('product.show',$product->slug) }}">

                                            @if($product->thumbnail)

                                            <img src="{{ asset('storage/products/'.$product->thumbnail) }}"
                                                alt="{{ $product->name }}">

                                            @else

                                            <img src="{{ asset('assets/images/no-image.png') }}" alt="No Image">

                                            @endif

                                        </a>

                                </div>

                                <!-- Card Body -->

                                <div class="product-body">

                                    <span class="product-category">

                                        {{ $product->category->name ?? 'Herbal Product' }}

                                    </span>

                                    <h4 class="product-title">

                                        <a href="{{ route('product.show',$product->slug) }}">

                                            {{ $product->name }}

                                        </a>

                                    </h4>

                                    <div class="product-rating">

                                        <i class="fas fa-star"></i>

                                        <i class="fas fa-star"></i>

                                        <i class="fas fa-star"></i>

                                        <i class="fas fa-star"></i>

                                        <i class="fas fa-star"></i>

                                    </div>

                                    <div class="product-price">

                                        @if($product->sale_price)

                                        <span class="sale-price">

                                            Rs {{ number_format($product->sale_price) }}

                                        </span>

                                        <span class="old-price">

                                            Rs {{ number_format($product->regular_price) }}

                                        </span>

                                        @else

                                        <span class="sale-price">

                                            Rs {{ number_format($product->regular_price) }}

                                        </span>

                                        @endif

                                    </div>

                                    <div class="product-actions">

                                        <a href="{{ route('product.show',$product->slug) }}" class="btn btn-hh w-100">

                                            View Details

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>



                        @empty

                        <div class="col-12">

                            <div class="empty-products">

                                <i class="fa-solid fa-box-open"></i>

                                <h4>

                                    No Products Found

                                </h4>

                                <p>

                                    We couldn't find any products matching your search.

                                </p>

                                <a href="{{ route('products') }}" class="btn btn-hh mt-3">

                                    View All Products

                                </a>

                            </div>

                        </div>

                        @endforelse

                    </div>

                    <!-- Pagination -->

                    @if($products->hasPages())

                    <div class="mt-5 d-flex justify-content-center">

                        {{ $products->links() }}

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection