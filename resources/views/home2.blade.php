@extends('layouts.app')

@section('title','Home')

@section('content')

<style>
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
</style>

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

                                <span>With Herbal Medicine</span>

                            </h1>

                            <p class="hero-text">

                                Experience authentic herbal treatment,
                                professional Hijama therapy and premium herbal
                                products under the supervision of
                                <strong>Dr. Ghouse Nazneen.</strong>

                            </p>

                            <div class="hero-btns">

                                <a href="#" class="btn btn-success btn-lg">

                                    Book Appointment

                                </a>

                                <a href="#" class="btn btn-outline-success btn-lg">

                                    Explore Products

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

                                <img src="{{ asset('assets/images/doctor.webp') }}" alt="Doctor">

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

                                <span>Hijama Therapy</span>

                            </h1>

                            <p class="hero-text">

                                Professional wet & dry Hijama performed
                                with complete hygiene and Sunnah methods.

                            </p>

                            <div class="hero-btns">

                                <a href="#" class="btn btn-success btn-lg">

                                    Book Session

                                </a>

                                <a href="#" class="btn btn-outline-success btn-lg">

                                    Learn More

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

                                <img src="{{ asset('assets/images/hijama.png') }}" alt="Hijama">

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

                                Premium

                                <span>Herbal Store</span>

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

                                <a href="#" class="btn btn-outline-success btn-lg">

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

                                <img src="{{ asset('assets/images/product.png') }}" alt="Products">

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

        </div>

    </div>



</section>



<!--<section class="hh-hero py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <div class="doctor-card">
          <div class="doctor-portrait">
            <span class="ribbon">Founder &amp; Hakeem</span>
            <div class="initials">GN</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <span class="eyebrow">Meet the doctor</span>
        <h2 class="section-title">Dr. Ghouse Nazneen <span class="text-gold">&mdash;</span> 15+ years of herbal practice</h2>
        <p class="section-lead">A certified herbal practitioner and Hijama therapist, Dr. Ghouse Nazneen blends classical Unani principles with modern clinical care. Patients travel from across the country for her trusted, personalised treatment plans.</p>
        <div class="row g-3 mt-2">
          <div class="col-sm-6"><div class="hh-card"><div class="icon-circle"><i class="fa-solid fa-user-doctor"></i></div><h3 class="h6 mb-2">Herbal Consultation</h3><p class="text-muted mb-0" style="font-size:.92rem">In-clinic and online consultations with customised herbal plans.</p></div></div>
          <div class="col-sm-6"><div class="hh-card"><div class="icon-circle"><i class="fa-solid fa-hand-holding-droplet"></i></div><h3 class="h6 mb-2">Hijama Therapy</h3><p class="text-muted mb-0" style="font-size:.92rem">Sterile wet &amp; dry cupping by certified practitioners.</p></div></div>
        </div>
        <a href="{{ route('about') }}" class="btn btn-outline-hh mt-4">More about Dr. Ghouse <i class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</section>-->

<section class="section bg-cream">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5">
            <div>
                <span class="eyebrow">Featured Products</span>
                <h2 class="section-title mb-0">BestCategories from our herbal store</h2>
            </div>
            <a href="{{ route('products') }}" class="btn btn-ghost">View all <i
                    class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <ul class="nav nav-pills justify-content-center mb-5 gap-3" id="prodTabs">
            <li class="nav-item"><button class="nav-link cat active btn btn-ghost" data-bs-toggle="pill"
                    data-bs-target="#skin">Skin Care</button></li>
            <li class="nav-item"><button class="nav-link cat btn btn-ghost" data-bs-toggle="pill"
                    data-bs-target="#hair">Hair Care</button></li>
            <li class="nav-item"><button class="nav-link cat btn btn-ghost" data-bs-toggle="pill"
                    data-bs-target="#health">Health Care</button></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="skin">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">SALE</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Neem &amp; Turmeric Face Pack</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹499 <del>₹699</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-spray-can-sparkles"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Rose Glow Herbal Toner</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹349</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-jar"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Saffron Brightening Cream</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹899 <del>₹1,099</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Aloe Vera Soothing Gel</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹299</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="hair">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">BEST</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Bhringraj Hair Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹449 <del>₹599</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Amla &amp; Shikakai Shampoo</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹399</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-jar"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Herbal Hair Mask</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹549</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Onion Black Seed Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹499 <del>₹649</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="health">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">BEST</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-mug-hot"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Immunity Booster Kadha</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹399</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Joint Pain Relief Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹599 <del>₹749</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-capsules"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Herbal Detox Capsules</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹699</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-flask"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Womens Wellness Tonic</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹549</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section bg-cream">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5">
            <div>
                <span class="eyebrow">Top Selling Products</span>
                <h2 class="section-title mb-0">HH Best Products</h2>
            </div>

        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="skin">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">SALE</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Neem &amp; Turmeric Face Pack</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹499 <del>₹699</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-spray-can-sparkles"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Rose Glow Herbal Toner</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹349</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-jar"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Saffron Brightening Cream</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹899 <del>₹1,099</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Aloe Vera Soothing Gel</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹299</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="hair">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">BEST</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Bhringraj Hair Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹449 <del>₹599</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Amla &amp; Shikakai Shampoo</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹399</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-jar"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Herbal Hair Mask</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹549</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Onion Black Seed Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹499 <del>₹649</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="health">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">BEST</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-mug-hot"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Immunity Booster Kadha</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹399</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Joint Pain Relief Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹599 <del>₹749</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-capsules"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Herbal Detox Capsules</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹699</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-flask"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Womens Wellness Tonic</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹549</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-cream">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5">
            <div>
                <span class="eyebrow">Top Soaps from our HH Store </span>
                <h2 class="section-title mb-0">HH Best Soaps </h2>
            </div>

        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="skin">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">SALE</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Neem &amp; Turmeric Face Pack</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹499 <del>₹699</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-spray-can-sparkles"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Rose Glow Herbal Toner</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹349</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-jar"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Saffron Brightening Cream</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹899 <del>₹1,099</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Skin Care</div>
                                <h5><a href="product-detail.html">Aloe Vera Soothing Gel</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹299</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="hair">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">BEST</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Bhringraj Hair Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹449 <del>₹599</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Amla &amp; Shikakai Shampoo</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹399</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-jar"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Herbal Hair Mask</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹549</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Hair Care</div>
                                <h5><a href="product-detail.html">Onion Black Seed Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹499 <del>₹649</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="health">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">BEST</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-mug-hot"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Immunity Booster Kadha</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹399</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-bottle-droplet"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Joint Pain Relief Oil</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹599 <del>₹749</del></div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <span class="tag">NEW</span>
                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-capsules"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Herbal Detox Capsules</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹699</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-thumb">

                                <button class="wishlist"><i class="fa-regular fa-heart"></i></button>
                                <i class="fa-solid fa-flask"></i>
                            </div>
                            <div class="product-body">
                                <div class="cat">Health Care</div>
                                <h5><a href="product-detail.html">Womens Wellness Tonic</a></h5>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star-half-stroke"></i> <span
                                        class="text-muted small">(48)</span></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price">₹549</div>
                                    <a href="#" class="btn btn-hh"><i class="fa-solid fa-bag-shopping"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section hijama-section" style="background-image:url('{{ asset('assets/images/hijama-bg.png') }}')">
    <div class="container">
        <div class="hijama-hero">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="eyebrow" style="color:#f0d997">Hijama Center</span>
                    <h2 class="section-title">Sterile, certified Hijama therapy &mdash; the prophetic way.</h2>
                    <p class="lead" style="color:rgba(255,255,255,.85)">Single-use cups, trained practitioners, private
                        treatment rooms and a calming, hygienic environment for men and women.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ route('hijama') }}" class="btn btn-gold">View Hijama Services</a>
                        <a href="{{ route('appointment') }}" class="btn btn-outline-light"
                            style="border-radius:999px;padding:12px 26px;font-weight:600">Book Session</a>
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





<!--<section class="section-sm">
    <div class="container">
        <div class="appt-cta">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow" style="color:#f0d997">Book your visit</span>
                    <h2 class="section-title">Ready to start your herbal healing journey?</h2>
                    <p class="lead mb-0">Book an in-clinic or online consultation with Dr. Ghouse Nazneen today.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="appointment.html" class="btn btn-gold btn-lg"><i
                            class="fa-solid fa-calendar-check me-2"></i>Book Appointment</a>
                </div>
            </div>
        </div>
    </div>
</section>-->

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="eyebrow">Get in touch</span>
                <h2 class="section-title">Visit our clinic or write to us</h2>
                <p class="section-lead">Our team is available 7 days a week to answer your questions about herbal
                    treatments, products and Hijama therapy.</p>
                <div class="row g-3 mt-3">
                    <div class="col-sm-6">
                        <div class="hh-card">
                            <div class="icon-circle"><i class="fa-solid fa-location-dot"></i></div>
                            <h3 class="h6">Clinic Address</h3>
                            <p class="text-muted mb-0 small">123 Herbal Avenue, Charminar Road,<br>Hyderabad 500002,
                                India</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="hh-card">
                            <div class="icon-circle"><i class="fa-solid fa-phone"></i></div>
                            <h3 class="h6">Call &amp; WhatsApp</h3>
                            <p class="text-muted mb-0 small">+91 98765 43210<br>Mon - Sat, 9am - 8pm</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <form class="hh-form hh-card" style="padding:32px">
                    <h3 class="mb-3" style="font-family:'Manrope';font-size:1.2rem">Send us a message</h3>
                    <div class="row g-3">
                        <div class="col-md-6"><label>Full Name</label><input class="form-control"
                                placeholder="Your name"></div>
                        <div class="col-md-6"><label>Phone</label><input class="form-control" placeholder="+91"></div>
                        <div class="col-12"><label>Email</label><input class="form-control" type="email"
                                placeholder="you@email.com"></div>
                        <div class="col-12"><label>Message</label><textarea class="form-control" rows="4"
                                placeholder="How can we help?"></textarea></div>
                        <div class="col-12"><button class="btn btn-hh w-100">Send Message <i
                                    class="fa-solid fa-paper-plane ms-1"></i></button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>


@endsection