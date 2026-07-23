<style>
/*=========================================
PREMIUM HARIS HERBAL PRODUCT CARD
=========================================*/

.product-card {

    background: #fff;

    border-radius: 22px;

    overflow: hidden;

    border: 1px solid #ececec;

    transition: .35s ease;

    height: 100%;

    position: relative;

    box-shadow: 0 8px 25px rgba(0, 0, 0, .05);
    background: linear-gradient(135deg, #f8fff8 0%, #eef8ef 45%, #ffffff 100%);

}

.product-card:hover {

    transform: translateY(-4px);

    border-color: #d7b06a;

    box-shadow: 0 18px 40px rgba(0, 0, 0, .10);

}

/*=========================================
IMAGE
=========================================*/

.product-image {

    height: 280px;

    overflow: hidden;

    position: relative;

    background: #f7f7f7;

}

.product-image img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    transition: .6s;

}

.product-image:hover img {

    transform: scale(1.06);

}

/*=========================================
OVERLAY
=========================================*/

.product-image::after {

    content: "";

    position: absolute;

    inset: 0;

    background: rgba(0, 0, 0, .12);

    opacity: 0;

    transition: .35s;

}

.product-image:hover::after {

    opacity: 1;

}

/*=========================================
BADGES
=========================================*/

.sale-badge {

    position: absolute;

    top: 16px;

    left: 16px;

    background: #c62828;

    color: #fff;

    padding: 7px 16px;

    border-radius: 30px;

    font-size: 12px;

    font-weight: 700;

    z-index: 10;

}

.featured-badge {

    position: absolute;

    top: 16px;

    right: 16px;

    background: #1f6d43;

    color: #fff;

    padding: 7px 16px;

    border-radius: 30px;

    font-size: 12px;

    font-weight: 700;

    z-index: 10;

}

/*=========================================
IMAGE ICONS
=========================================*/

.product-icons {

    position: absolute;

    bottom: 20px;

    left: 50%;

    transform: translateX(-50%) translateY(20px);

    display: flex;

    gap: 12px;

    opacity: 0;

    transition: .35s;

    z-index: 10;

}

.product-image:hover .product-icons {

    opacity: 1;

    transform: translateX(-50%) translateY(0);

}

.product-icons a {

    width: 46px;

    height: 46px;

    border-radius: 50%;

    background: #fff;

    color: #1f6d43;

    display: flex;

    align-items: center;

    justify-content: center;

    text-decoration: none;

    transition: .3s;

    box-shadow: 0 8px 20px rgba(0, 0, 0, .15);

}

.product-icons a:hover {

    background: #1f6d43;

    color: #fff;

}

/*=========================================
BODY
=========================================*/

.product-body {

    padding: 24px;

    text-align: center;

}

/*=========================================
CATEGORY
=========================================*/

.category {

    display: block;

    text-transform: uppercase;

    letter-spacing: 2px;

    font-size: 12px;

    color: #9a9a9a;

    margin-bottom: 12px;

}

/*=========================================
PRODUCT TITLE
=========================================*/

.product-body h5 {

    margin: 0 0 12px;

    font-size: 22px;

    font-weight: 700;

    line-height: 1.3;

}

.product-body h5 a {

    text-decoration: none;

    color: #133b27;

    transition: .3s;

}

.product-body h5 a:hover {

    color: #caa24c;

}

/*=========================================
RATING
=========================================*/

.rating {

    margin-bottom: 12px;

}

.rating i {

    color: #f4b400;

    font-size: 14px;

}

.rating span {

    margin-left: 6px;

    color: #666;

    font-size: 14px;

}

/*=========================================
DESCRIPTION
=========================================*/

.product-body p {

    color: #666;

    font-size: 15px;

    line-height: 1.6;

    margin: 0 0 10px;

    min-height: auto;

}

/*=========================================
PRICE
=========================================*/

.price {

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 12px;

    margin: 10px 0 14px;

}

.sale {

    font-size: 22px;

    font-weight: 800;

    color: #1f6d43;

}

.price del {

    color: #999;

    font-size: 16px;

    margin: 0;

}

/*=========================================
BUTTON
=========================================*/

.cart-btn {

    width: 100%;

    height: 52px;

    border-radius: 12px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    text-decoration: none;

    background: linear-gradient(135deg,
            #1f6d43,
            #2d7b4d);

    color: #fff;

    font-size: 16px;

    font-weight: 600;

    transition: .3s;

}

.cart-btn:hover {

    background: linear-gradient(135deg,
            #174f31,
            #1f6d43);

    color: #fff;

}

/*=========================================
DIVIDER
=========================================*/

.product-divider {

    border: none;

    border-top: 1px solid #ececec;

    margin: 18px 0;

}

/*=========================================
BOTTOM LINKS
=========================================*/

.product-links {

    display: flex;

    align-items: center;

    justify-content: center;

}

.product-links a {

    flex: 1;

    text-decoration: none;

    color: #1f6d43;

    font-size: 14px;

    transition: .3s;

}

.product-links a:first-child {

    border-right: 1px solid #ddd;

}

.product-links a:hover {

    color: #caa24c;

}

.product-links i {

    margin-right: 6px;

}

/*=========================================
RESPONSIVE
=========================================*/

@media(max-width:991px) {

    .product-image {

        height: 250px;

    }

}

@media(max-width:576px) {

    .product-body {

        padding: 20px;

    }

    .sale {

        font-size: 20px;

    }

}
</style>

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">
  
    <div class="product-card">

        {{-- ===========================
        PRODUCT IMAGE
        ============================ --}}

        <div class="product-image">

            <a href="{{ route('product.show',$product->slug) }}">

                @if($product->thumbnail)

                <img src="{{ asset('storage/products/'.$product->thumbnail) }}" alt="{{ $product->name }}">

                @else

                <img src="https://via.placeholder.com/600x600" alt="{{ $product->name }}">

                @endif

            </a>

            {{-- Sale Badge --}}
            @if($product->sale_price)

            <span class="sale-badge">

                SALE

            </span>

            @endif


            {{-- Featured Badge --}}
            @if($product->featured)

            <span class="featured-badge">

                FEATURED

            </span>

            @endif


            {{-- Hover Icons --}}
            <div class="product-icons">

                <a href="{{ route('product.show',$product->slug) }}" title="Quick View">

                    <i class="fa-solid fa-eye"></i>

                </a>

                <a href="#" title="Wishlist">

                    <i class="fa-regular fa-heart"></i>

                </a>

            </div>

        </div>

        {{-- ===========================
        PRODUCT BODY
        ============================ --}}

        <div class="product-body">

            {{-- Category --}}
            <span class="category">

                {{ $product->category->name }}

            </span>


            {{-- Product Name --}}
            <h5>

                <a href="{{ route('product.show',$product->slug) }}">

                    {{ $product->name }}

                </a>

            </h5>


            {{-- Rating --}}
            <div class="product-rating">

                @php
                $rating = $product->rating ?? 5;
                $reviewCount = \App\Models\Review::where('product_id', $product->id)
                ->where('approved',1)
                ->count();
                @endphp

                @for($i=1;$i<=5;$i++) @if($i <=round($rating)) <i class="fas fa-star text-warning"></i>
                    @else
                    <i class="far fa-star text-warning"></i>
                    @endif
                    @endfor

                    <span class="ms-2">
                        {{ number_format($rating,1) }}
                    </span>

            </div>


            {{-- Short Description --}}
            <p>

                {{ \Illuminate\Support\Str::limit($product->short_description,55) }}

            </p>


            {{-- Price --}}
            <div class="price">

                @if($product->sale_price)

                <span class="sale">

                    Rs. {{ number_format($product->sale_price) }}

                </span>

                <del>

                    Rs. {{ number_format($product->regular_price) }}

                </del>

                @else

                <span class="sale">

                    Rs. {{ number_format($product->regular_price) }}

                </span>

                @endif

            </div>


            {{-- Button --}}
            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-primary">
                View Product
            </a>




        </div>

    </div>

</div>