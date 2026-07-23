@extends('layouts.app')

@section('title','Home')

@section('content')

<style>
    html,body{scroll-behavior:smooth; overflow-x: hidden;}
.nav-link.cat {
    border: 0px !important;
}

.nav-link.cat.active {
    color: white !important;
    background-color: #1f6b46 !important;
}

.nav-link.cat:hover {
    background-color: transparent !important;
    border: 1px solid #1f6b46 !important;
    color: #1f6b46 !important;
}

/* ===========================
   SUB CATEGORY CARD
=========================== */

.subcategory-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    transition: .35s ease;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
    height: 100%;
    text-align: center;
    border: 1px solid #eef2ee;
}

.subcategory-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, .12);
}

.subcategory-image {
    height: 220px;
    overflow: hidden;
    background: #f8faf7;
}

.subcategory-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .4s;
}

.subcategory-card:hover img {
    transform: scale(1.08);
}

.subcategory-body {
    padding: 22px;
}

.subcategory-body h5 {
    color: #1d3b2a;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 10px;
}

.subcategory-body span {
    color: #5b7b63;
    font-size: 15px;
    font-weight: 600;
}

.subcategory-card:hover span {
    color: #2e7d32;
}

/* Category Tabs */

#prodTabs {
    gap: 15px !important;
}

#prodTabs .nav-link {
    background: #fff;
    color: #2f5d3a;
    border: 2px solid #d9e7d8;
    border-radius: 50px;
    padding: 12px 28px;
    font-size: 16px;
    font-weight: 600;
    transition: all .35s ease;
    box-shadow: 0 8px 20px rgba(0, 0, 0, .05);
}

#prodTabs .nav-link:hover {
    background: #2f7d4a;
    color: #fff;
    border-color: #2f7d4a;
    transform: translateY(-3px);
}
/*=========================
WELCOME POPUP
==========================*/

#popupOverlay{
   position:fixed;
    inset:0;
    background:rgba(0,0,0,.65);
    backdrop-filter:blur(3px);
    z-index:9998;
    opacity:0;
    visibility:hidden;
    transition:.4s;
}

#welcomePopup{
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%) scale(.85);
    width:700px;          /* Width */
    max-width:92%;
    border-radius:18px;
    overflow:hidden;
    background:#fff;
    box-shadow:0 25px 70px rgba(0,0,0,.35);
    z-index:9999;
    opacity:0;
    visibility:hidden;
    transition:.45s ease;
}

#welcomePopup img{
    display:block;
    width:100%;
    height:440px;        /* Height */
    object-fit:cover;
}
#welcomePopup .close-btn{
    position:absolute;
    bottom:18px;
    left:50%;
    transform:translateX(-50%);
    padding:10px 30px;
    border:none;
    border-radius:8px;
    background:#194d33;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

#welcomePopup .close-btn:hover{
    background:#0f3723;
}


#welcomePopup.show{
    opacity:1;
    visibility:visible;
    transform:translate(-50%,-50%) scale(1);
}

#popupOverlay.show{
    opacity:1;
    visibility:visible;
}

#closePopup{

    position:absolute;

    right:15px;
    top:15px;

    width:45px;
    height:45px;

    border:none;

    border-radius:50%;

    background:#194d33;

    color:#fff;

    font-size:18px;

    cursor:pointer;

    transition:.3s;

    z-index:10;

}

#closePopup:hover{

    transform:rotate(90deg);

    background:#0f3522;

}

@media(max-width:768px){

    #welcomePopup{

         width:95%;
        border-radius:15px;

    }

    #closePopup{

        width:38px;
        height:38px;

        font-size:15px;

    }

}
.section-header{
    gap:20px;
}

@media (max-width:576px){

    .section-header{
        align-items:center !important;
        text-align:center;
    }

    .section-header .section-title{
        font-size:32px;
        margin-top:10px;
    }

    .section-header .eyebrow{
        display:block;
        margin-bottom:10px;
    }

    .section-header .btn-hh{
        width:170px;
        border-radius:50px;
        padding:12px 20px;
    }
     .hijama-section{
        text-align:center;
    }

    .hijama-section .section-title{
        font-size:30px;
        line-height:1.3;
        margin-bottom:15px;
    }

    .hijama-section .lead{
        font-size:15px;
        line-height:1.7;
        margin-bottom:20px;
    }

    /* Buttons */
    .hijama-section .d-flex{
        flex-direction:column;
        align-items:center;
        gap:12px !important;
    }

    .hijama-section .btn{
        width:100%;
        max-width:260px;
        padding:12px 20px;
    }

    /* Service Cards */
    .hijama-section .service-card{
        padding:20px 12px;
        border-radius:18px;
        min-height:130px;

        display:flex;
        flex-direction:column;
        justify-content:center;
        align-items:center;
    }

    .hijama-section .service-card i{
        font-size:30px !important;
        margin-bottom:12px !important;
    }

    .hijama-section .service-card h3{
        font-size:16px;
        line-height:1.4;
    }


}
</style>


<!-- ===============================
WELCOME POPUP
================================ -->

<div id="popupOverlay"></div>

<div id="welcomePopup">

    <button id="closePopup">
        <i class="fas fa-times"></i>
    </button>

    <img src="{{ asset('assets/images/slider-banner.jpg') }}"
         alt="Haris Herbal">

         

</div>

<section class="hero-slider">

    <div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

        <div class="carousel-inner">

         

            <!--====================== SLIDE 1 ======================-->

            <div class="carousel-item active">

                <div class="container h-100">

                    <div class="row align-items-center h-100">

                        <div class="col-lg-6 hero-content">

                            <span class="hero-badge">
                                🌿 Premium Herbal Clinic
                            </span>

                            <h1 class="hero-heading">

                                Natural Healing

                                <span>for a Healthier Life</span>

                            </h1>

                            <p class="hero-text">

                                Experience authentic herbal treatment,
                                professional Hijama therapy and premium herbal
                                products under the supervision of
                                <strong>Dr. Ghouse Nazneen.</strong>

                            </p>

                            <div class="hero-btns">

                                <a href="{{ route('appointment') }}" class="btn btn-success btn-lg">

                                    Book Appointment

                                </a>

                                <a href="{{ route('products') }}" class="btn btn-outline-success btn-lg">

                                    Shop Herbal Products

                                </a>

                            </div>

                            <div class="hero-stats">

                                <div>

                                    <h2>15+</h2>

                                    <p>Years Experience</p>

                                </div>

                                <div>

                                    <h2>8500+</h2>

                                    <p>Patients</p>

                                </div>

                                <div>

                                    <h2>120+</h2>

                                    <p>Products</p>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="hero-image">

                                <img src="{{ asset('assets/images/slide-1.png') }}" alt="Doctor">

                                <div class="hero-circle one"></div>

                                <div class="hero-circle two"></div>

                                <div class="hero-card">

                                    <i class="fa-solid fa-leaf"></i>

                                    <div>

                                        <strong>Certified</strong>

                                        <span>Herbal Specialist</span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!--====================== SLIDE 2 ======================-->

            <div class="carousel-item">

                <div class="container h-100">

                    <div class="row align-items-center h-100">

                        <div class="col-lg-6 hero-content">

                            <span class="hero-badge">

                                🌿 Certified Hijama Centre

                            </span>

                            <h1 class="hero-heading">

                                Safe

                                <span>Professional Sunnah Hijama Therapy</span>

                            </h1>

                            <p class="hero-text">

                                Performed by trained practitioners in a clean, hygienic, and comfortable environment for
                                your complete peace of mind.

                            </p>

                            <div class="hero-btns">

                                <a href="{{ route('appointment') }}" class="btn btn-success btn-lg">

                                    Book Hijama Session

                                </a>

                                <a href="#" class="btn btn-outline-success btn-lg">

                                    Hujama benefits

                                </a>

                            </div>

                            <div class="hero-stats">

                                <div>

                                    <h2>100%</h2>

                                    <p>Safe</p>

                                </div>

                                <div>

                                    <h2>7</h2>

                                    <p>Days Open</p>

                                </div>

                                <div>

                                    <h2>24/7</h2>

                                    <p>Support</p>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="hero-image">

                                <img src="{{ asset('assets/images/slide-2.png') }}" alt="Hijama">

                                <div class="hero-circle one"></div>

                                <div class="hero-circle two"></div>

                                <div class="hero-card">

                                    <i class="fa-solid fa-hand-holding-medical"></i>

                                    <div>

                                        <strong>Trusted</strong>

                                        <span>Hijama Centre</span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!--====================== SLIDE 3 ======================-->

            <div class="carousel-item">

                <div class="container h-100">

                    <div class="row align-items-center h-100">

                        <div class="col-lg-6 hero-content">

                            <span class="hero-badge">

                                🌿 Organic Products

                            </span>

                            <h1 class="hero-heading">

                                Discover the Power of Nature

                                <span>Herbal Products for Better Health</span>

                            </h1>

                            <p class="hero-text">

                                Pure herbal skincare,
                                hair care and health care products
                                made with natural ingredients.

                            </p>

                            <div class="hero-btns">

                                <a href="#" class="btn btn-success btn-lg">

                                    Shop Now

                                </a>

                                <a href="{{ route('products') }}" class="btn btn-outline-success btn-lg">

                                    View Products

                                </a>

                            </div>

                            <div class="hero-stats">

                                <div>

                                    <h2>100%</h2>

                                    <p>Organic</p>

                                </div>

                                <div>

                                    <h2>50+</h2>

                                    <p>Categories</p>

                                </div>

                                <div>

                                    <h2>Fast</h2>

                                    <p>Delivery</p>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="hero-image">

                                <img src="{{ asset('assets/images/slide-3.png') }}" alt="Products">

                                <div class="hero-circle one"></div>

                                <div class="hero-circle two"></div>

                                <div class="hero-card">

                                    <i class="fa-solid fa-seedling"></i>

                                    <div>

                                        <strong>Premium</strong>

                                        <span>Natural Herbs</span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!--====================== SLIDE 4 ======================-->
            <!--  <div class="carousel-item">

                <img src="{{ asset('assets/images/not-btn.png') }}" class="d-block w-100"
                    style="height:700px; object-fit:cover;" alt="Natural Healing for a Healthier Skin">

            </div>-->





        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

        <div class="carousel-indicators">

            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>

            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>

            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="3"></button>


        </div>

    </div>



</section>



<section class="section bg-cream">
    <div class="container">

        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5">
            <div>
                <span class="eyebrow">Categories</span>
                <h2 class="section-title mb-0">
                    Browse Our Herbal Categories
                </h2>
            </div>

            <a href="{{ route('products') }}" class="btn btn-ghost">
                View All
                <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <!-- Category Tabs -->
        <ul class="nav nav-pills justify-content-center mb-5 gap-3">

            @foreach($categories as $category)

            <li class="nav-item">

                <button class="btn-gold nav-link cat {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill"
                    data-bs-target="#category{{ $category->id }}" type="button">

                    {{ $category->name }}

                </button>

            </li>

            @endforeach

        </ul>

        <!-- Tab Content -->
        <div class="tab-content">

            @foreach($categories as $category)

            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="category{{ $category->id }}">

                <div class="row g-4">

                    @forelse($category->subcategories as $subcategory)

                    <div class="col-md-6 col-lg-3">

                        
                            <a href="{{ route('subcategory.show', [
    'categorySlug' => $category->slug,
    'subCategorySlug' => $subcategory->slug
]) }}" class="text-decoration-none">

                            <div class="subcategory-card">

                                <div class="subcategory-image">

                                    @if($subcategory->image)

                                    <img src="{{ asset('storage/subcategories/'.$subcategory->image) }}"
                                        alt="{{ $subcategory->name }}">

                                    @else

                                    <img src="{{ asset('assets/images/no-image.png') }}" alt="No Image">

                                    @endif

                                </div>

                                <div class="subcategory-body">

                                    <h5>{{ $subcategory->name }}</h5>

                                    <span>
                                        Browse Products
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </span>

                                </div>

                            </div>

                        </a>

                    </div>

                    @empty

                    <div class="col-12">

                        <div class="alert alert-light text-center">

                            No Sub Categories Available

                        </div>

                    </div>

                    @endforelse

                </div>

            </div>

            @endforeach

        </div>

    </div>
</section>


<section class="section bg-cream">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5">

    <div>

        <span class="eyebrow">

            Featured Products

        </span>

        <h2 class="section-title mb-0">

            Our Featured Products

        </h2>

    </div>

    <a href="{{ route('products') }}" class="btn btn-hh">

        View All

    </a>

</div>

       <div class="row g-4">

    @forelse($featuredProducts as $product)

        <div class="col-md-6 col-lg-3">

            <div class="product-card">

                <!-- Product Image -->

                <div class="product-thumb">

                    @if($product->sale_price && $product->sale_price < $product->regular_price)

                        <span class="tag">

                            SALE

                        </span>

                    @elseif($product->new_arrival)

                        <span class="tag">

                            NEW

                        </span>

                    @elseif($product->best_seller)

                        <span class="tag">

                            BEST

                        </span>

                    @endif

                    <a href="{{ route('product.show',$product->slug) }}">

                        @if($product->thumbnail)

                            <img src="{{ asset('storage/products/'.$product->thumbnail) }}"
                                 class="img-fluid w-100 h-100"
                                 style="object-fit:cover;">

                        @else

                            <img src="{{ asset('assets/images/no-image.png') }}"
                                 class="img-fluid w-100 h-100"
                                 style="object-fit:cover;">

                        @endif

                    </a>

                </div>

                <!-- Body -->

                <div class="product-body">

                    <div class="cat">

                        {{ $product->category->name ?? 'Herbal' }}

                    </div>

                    <h5>

                        <a href="{{ route('product.show',$product->slug) }}">

                            {{ $product->name }}

                        </a>

                    </h5>

                    <div class="stars">

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <div class="price">

                            @if($product->sale_price)

                                Rs {{ number_format($product->sale_price) }}

                                <del>

                                    Rs {{ number_format($product->regular_price) }}

                                </del>

                            @else

                                Rs {{ number_format($product->regular_price) }}

                            @endif

                        </div>

                        <a href="{{ route('product.show',$product->slug) }}"

                           class="btn btn-hh">

                            <i class="fa-solid fa-eye"></i>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-warning text-center">

                No Featured Products Available.

            </div>

        </div>

    @endforelse

</div>
    </div>
</section>





<section class="section py-5">

    <div class="container">

        <div class="section-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">

            <div>

                <span class="eyebrow">

                    New Arrivals

                </span>

                <h2 class="section-title">

                    Latest Products

                </h2>

            </div>

            <a href="{{ route('products') }}" class="btn btn-hh">

                View All

            </a>

        </div>

        <div class="row">

            @forelse($newArrivalProducts as $product)

                @include('partials.product-card')

            @empty

                <div class="col-12 text-center">

                    <p>No New Arrival Products.</p>

                </div>

            @endforelse

        </div>

    </div>

</section>


<section class="section bg-light py-5">

    <div class="container">

        <div class="section-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">

            <div>

                <span class="eyebrow">

                    Trending Products

                </span>

                <h2 class="section-title">

                    Most Popular Products

                </h2>

            </div>

            <a href="{{ route('products') }}" class="btn btn-hh">

                View All

            </a>

        </div>

        <div class="row">

            @forelse($trendingProducts as $product)

                @include('partials.product-card')

            @empty

                <div class="col-12">

                    <div class="alert alert-warning text-center">

                        No Trending Products Available.

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



<section class="section hijama-section" style="background-image:url('{{ asset('assets/images/hijama-bg.png') }}')">
    <div class="container">
        <div class="hijama-hero">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="eyebrow" style="color:#f0d997">Hijama Center</span>
                    <h2 class="section-title">Sterile, certified Hijama therapy &mdash; the prophetic
                        way.</h2>
                    <p class="lead" style="color:rgba(255,255,255,.85)">Single-use cups, trained
                        practitioners, private
                        treatment rooms and a calming, hygienic environment for men and women.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="#" class="btn btn-gold">View Hijama Services</a> <!--{{ route('hijama') }}-->
                        <a href="{{ route('appointment') }}" class="btn btn-outline-light"
                            style="border-radius:999px;padding:12px 26px;font-weight:600">Book
                            Session</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="service-card text-center"
                                style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:#fff">
                                <i class="fa-solid fa-droplet fa-2x text-gold mb-2"></i>
                                <h3 class="h6 mb-0" style="color:#fff">Wet Hijama</h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="service-card text-center"
                                style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:#fff">
                                <i class="fa-solid fa-circle-dot fa-2x text-gold mb-2"></i>
                                <h3 class="h6 mb-0" style="color:#fff">Dry Hijama</h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="service-card text-center"
                                style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:#fff">
                                <i class="fa-solid fa-fire fa-2x text-gold mb-2"></i>
                                <h3 class="h6 mb-0" style="color:#fff">Fire Cupping</h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="service-card text-center"
                                style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:#fff">
                                <i class="fa-solid fa-hand-holding-medical fa-2x text-gold mb-2"></i>
                                <h3 class="h6 mb-0" style="color:#fff">Sunnah Points</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



@include('partials.customer-reviews')

<script>

window.addEventListener("load",function(){

    setTimeout(function(){

        document.getElementById("popupOverlay").classList.add("show");
        document.getElementById("welcomePopup").classList.add("show");

    },700);

});

function closePopup(){

    document.getElementById("popupOverlay").classList.remove("show");
    document.getElementById("welcomePopup").classList.remove("show");

}

document.getElementById("closePopup").addEventListener("click",closePopup);

document.getElementById("popupOverlay").addEventListener("click",closePopup);




const lenis = new Lenis({
    duration:1.2,
    smoothWheel:true,
});

function raf(time){
    lenis.raf(time);
    requestAnimationFrame(raf);
}
requestAnimationFrame(raf);

const btn=document.getElementById("scrollTop");

window.addEventListener("scroll",()=>{
    btn.style.display=window.scrollY>300?"block":"none";
});

btn.onclick=()=>{
    lenis.scrollTo(0);
};





</script>

@endsection

