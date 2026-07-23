<!-- ==========================================
RELATED PRODUCTS
========================================== -->

@if($relatedProducts->count())

<section class="related-products py-5">

    <div class="container">

        <div class="section-heading text-center mb-5">

            <h2>You May Also Like</h2>

            <p>Related products from the same category</p>

        </div>

        <div class="row">

            @foreach($relatedProducts as $item)

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="related-product-card">

                    {{-- Product Image --}}

                    <a href="{{ route('product.show',$item->slug) }}">

                        @php
                            $image = $item->images->first();
                        @endphp

                        @if($image)

                        <img
                            src="{{ asset('storage/products/gallery/'.$image->image) }}"
                            class="img-fluid">

                        @else

                        <img
                            src="https://placehold.co/400x400?text=No+Image"
                            class="img-fluid">

                        @endif

                    </a>

                    <div class="p-3">

                        {{-- Category --}}

                        <small class="text-success">

                            {{ $item->category->name ?? '' }}

                        </small>

                        {{-- Product Name --}}

                        <h5 class="mt-2">

                            <a href="{{ route('product.show',$item->slug) }}">

                                {{ Str::limit($item->name,30) }}

                            </a>

                        </h5>

                        {{-- Rating --}}

                        <div class="mb-2">

                            @for($i=1;$i<=5;$i++)

                                @if($i<=round($item->rating))

                                    <i class="fas fa-star text-warning"></i>

                                @else

                                    <i class="far fa-star text-warning"></i>

                                @endif

                            @endfor

                        </div>

                        {{-- Price --}}

                        <div class="product-price">

                            @if($item->sale_price)

                                <span class="sale-price">

                                    PKR {{ number_format($item->sale_price) }}

                                </span>

                                <span class="regular-price">

                                    PKR {{ number_format($item->regular_price) }}

                                </span>

                            @else

                                <span class="sale-price">

                                    PKR {{ number_format($item->regular_price) }}

                                </span>

                            @endif

                        </div>

                        {{-- Button --}}

                        <a href="{{ route('product.show',$item->slug) }}"
                           class="btn btn-success w-100 mt-3">

                            View Details

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

@endif