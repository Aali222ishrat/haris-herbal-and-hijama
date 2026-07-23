<style>
/* ===========================
   NAVBAR STICKY
=========================== */

.hh-navbar {
    position: relative;
    width: 100%;
    z-index: 999;
    transition: all .35s ease;
}

.hh-navbar.nav-fixed {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: #fff;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    animation: slideDown .4s ease;
}

@keyframes slideDown {

    from {
        transform: translateY(-100%);
        opacity: 0;
    }

    to {
        transform: translateY(0);
        opacity: 1;
    }

}

/*==================================================
        PREMIUM STICKY NAVBAR
==================================================*/

.hh-navbar {
    position: relative;
    width: 100%;
    z-index: 999;
    padding: 5px 0;
    background: #fff;
    transition: all .4s ease;
}

/* Scroll Effect */

.hh-navbar.nav-fixed {

    position: fixed;
    top: 0;
    left: 0;
    width: 100%;

    padding: 10px 0;

    background: rgba(255, 255, 255, .96);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    box-shadow: 0 10px 30px rgba(0, 0, 0, .08);

    animation: navbarSlide .45s ease;
}

/* Logo */

.hh-navbar .navbar-brand {

    transition: .4s;

}

.hh-navbar.nav-fixed .navbar-brand {

    transform: scale(.93);

}

/* Links */

.hh-navbar .nav-link {

    transition: .3s;

}

.hh-navbar.nav-fixed .nav-link {

    padding-top: 6px;
    padding-bottom: 6px;

}

/* Appointment Button */

.hh-navbar .btn-hh {

    transition: .35s;

}

.hh-navbar.nav-fixed .btn-hh {

    padding: 10px 22px;

}

/* Animation */

@keyframes navbarSlide {

    from {

        transform: translateY(-100%);
        opacity: 0;

    }

    to {

        transform: translateY(0);
        opacity: 1;

    }

}

/* ===========================
   TOPBAR DROPDOWN
=========================== */

.topbar-dropdown {

    border: none;
    border-radius: 12px;
    overflow: hidden;

    background: #fff;

    min-width: 220px;

    padding: 8px 0;

    box-shadow: 0 15px 35px rgba(0, 0, 0, .18);

    animation: topbarDrop .28s ease;

}

.topbar-dropdown .dropdown-item {

    color: #222 !important;

    font-weight: 600;

    padding: 10px 18px;

    transition: .25s;

}

.topbar-dropdown .dropdown-item i {

    width: 20px;

    color: #1f7a4d;

}

.topbar-dropdown .dropdown-item:hover {

    background: #f4f8f5;

    color: #1f7a4d !important;

    padding-left: 24px;

}

@keyframes topbarDrop {

    from {

        opacity: 0;
        transform: translateY(15px);

    }

    to {

        opacity: 1;
        transform: translateY(0);

    }

}

/* ===========================
   NAVBAR DROPDOWN
=========================== */

.hh-navbar .dropdown-menu {

    border: none;

    border-radius: 14px;

    margin-top: 15px;

    padding: 10px 0;

    min-width: 240px;

    box-shadow: 0 18px 45px rgba(0, 0, 0, .12);

    animation: navDrop .35s ease;

}

.hh-navbar .dropdown-item {

    padding: 12px 22px;

    font-weight: 600;

    transition: .3s;

}

.hh-navbar .dropdown-item:hover {

    background: #eef7f0;

    color: #1f7a4d;

    padding-left: 28px;

}

@keyframes navDrop {

    from {

        opacity: 0;

        transform: translateY(20px) scale(.96);

    }

    to {

        opacity: 1;

        transform: translateY(0) scale(1);

    }

}

/*=========================
CART BADGE
=========================*/

.btn-ghost {

    position: relative;

}

#cartCount {

    font-size: 11px;

    min-width: 20px;

    height: 20px;

    line-height: 20px;

    padding: 0 6px;

    font-weight: 700;

}

/*==============================
 MOBILE LOGO
===============================*/

@media (max-width: 480px) {

    .navbar-brand span:last-child {
        display: none;
    }

    .navbar-brand {
        padding: 0;
    }

    .navbar-brand img {
        width: 55px;
        height: auto;
    }

}
/*==================================
TRACK ORDER ICON
==================================*/

.track-order-icon{

    width:44px;
    height:44px;

    border:2px solid #198754;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    color:#198754;

    font-size:18px;

    text-decoration:none;

    transition:all .35s ease;

    position:relative;

}

.track-order-icon:hover{

    background:#198754;

    color:#fff;

    transform:translateY(-3px);

    box-shadow:0 8px 20px rgba(25,135,84,.35);

}

.track-order-icon i{

    transition:.35s;

}

.track-order-icon:hover i{

    transform:translateX(3px);

}
/*==================================
CART BADGE
==================================*/

.track-order-icon .badge{

    font-size:10px;

    min-width:20px;

    height:20px;

    display:flex;

    align-items:center;

    justify-content:center;

    border:2px solid #fff;

    font-weight:600;

}
</style>

<div class="hh-topbar">
    <div class="container d-flex flex-wrap justify-content-between gap-2">

        <div>
            <i class="fa-solid fa-phone"></i>
            {{ $setting->phone ?? '+92 300 0000000' }}



            <i class="fa-solid fa-envelope"></i>
            {{ $setting->email ?? 'info@harisherbal.com' }}
        </div>

        <div class="d-flex align-items-center gap-2">

            <div class="dropdown">

                <a class="text-white dropdown-toggle text-decoration-none" href="#" data-bs-toggle="dropdown">

                    <i class="fa-solid fa-share-nodes"></i> Follow Us

                </a>

                <ul class="dropdown-menu dropdown-menu-end topbar-dropdown">

                    <li>
                        <a class="dropdown-item" href="{{ $setting?->facebook ?? '#' }}" target="_blank">

                            <i class="fab fa-facebook text-primary"></i>
                            Facebook (Herbal)

                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ $setting?->facebook2 ?? '#' }}" target="_blank">

                            <i class="fab fa-facebook text-primary"></i>
                            Facebook (Hijama)

                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ $setting?->instagram ?? '#' }}" target="_blank">

                            <i class="fab fa-instagram text-danger"></i>
                            Instagram

                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ $setting?->tiktok ?? '#' }}" target="_blank">

                            <i class="fab fa-tiktok"></i>
                            TikTok (Herbal)

                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{ $setting?->tiktok2 ?? '#' }}" target="_blank">

                            <i class="fab fa-tiktok"></i>
                            TikTok (Hijama)

                        </a>
                    </li>

                </ul>

            </div>



            {{-- Address --}}
            <i class="fa-solid fa-location-dot"></i>
            {{ $setting->address ?? 'Pakistan' }}



            @guest

            <!--<a href="{{ route('login') }}">Login</a> /
            <a href="{{ route('register') }}">Register</a>-->

            @else

           <!-- @if(auth()->user()->role == 'admin')
            <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
            @endif-->



            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit"
                    style="background:none;border:none;padding:0;color:white;text-decoration:none;cursor:pointer;font-weight:bold;">
                    Logout
                </button>
            </form>

            @endguest

        </div>

    </div>
</div>

<nav class="navbar navbar-expand-xl hh-navbar">

    <div class="container">

        <a class="navbar-brand" href="{{ url('/') }}">
            <span class="brand-mark">
                <img src="{{ asset('assets/images/logo.png') }}">
            </span>

            <span>
                Haris Herbal
                <small>by Dr. Ghouse Nazneen</small>
            </span>
        </a>

        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#hhNav">

            <i class="fa-solid fa-bars"></i>

        </button>

        <div class="collapse navbar-collapse" id="hhNav">

            <ul class="navbar-nav mx-auto">

                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li>
                            <a class="dropdown-item" href="{{ route('products') }}">
                                All Products
                            </a>
                        </li>

                <!-- Dynamic Categories -->
                @foreach($categories as $category)

                @if($category->subcategories->count())

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">

                        {{ $category->name }}

                    </a>

                    <ul class="dropdown-menu shadow border-0">

                        <!-- View All -->
                        <li>
                            <a class="dropdown-item fw-bold" href="{{ route('category.show', $category->slug) }}">
                                View All
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- Sub Categories -->
                        @foreach($category->subcategories as $subcategory)

                        <li>

                            <a class="dropdown-item" href="{{ route('subcategory.show', [
                $category->slug,
                $subcategory->slug
            ]) }}">

                                {{ $subcategory->name }}

                            </a>

                        </li>

                        @endforeach

                    </ul>

                </li>

                @else

                <li class="nav-item">

                    <a class="nav-link" href="{{ route('category.show', $category->slug) }}">

                        {{ $category->name }}

                    </a>

                </li>

                @endif

                @endforeach


               

            </ul>

            <div class="d-flex align-items-center gap-2">

                @php
                $cartCount = \App\Models\Cart::where('session_id', session()->getId())
                ->sum('quantity');
                @endphp

                <a href="{{ route('cart.index') }}"
   class="track-order-icon position-relative"
   title="Shopping Cart">

    <i class="fa-solid fa-bag-shopping"></i>

    <span id="cartCount"
          class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $cartCount ? '' : 'd-none' }}">

        {{ $cartCount }}

    </span>

</a>

                <a href="{{ route('track.order') }}"
   class="track-order-icon"
   title="Track Order">

    <i class="fa-solid fa-truck-fast"></i>

</a>

                <a href="{{ route('appointment') }}" class="btn btn-hh">
                    <i class="fa-solid fa-calendar-check me-1"></i>
                    Book Appointment
                </a>

            </div>

        </div>

    </div>

</nav>

<script>
const navbar = document.getElementById('mainNavbar');

window.addEventListener('scroll', function() {

    if (window.scrollY > 60) {
        navbar.classList.add('nav-fixed');
    } else {
        navbar.classList.remove('nav-fixed');
    }

});
</script>