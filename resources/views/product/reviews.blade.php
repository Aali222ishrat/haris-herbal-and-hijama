@php

$reviews = $product->reviews;

if(!($reviews instanceof \Illuminate\Database\Eloquent\Collection))
{
    $reviews = collect();
}

$totalReviews = $reviews->count();

$averageRating = $totalReviews
    ? round($reviews->avg('rating'),1)
    : 0;

$fiveStar = $reviews->where('rating',5)->count();
$fourStar = $reviews->where('rating',4)->count();
$threeStar = $reviews->where('rating',3)->count();
$twoStar = $reviews->where('rating',2)->count();
$oneStar = $reviews->where('rating',1)->count();

@endphp

<section class="customer-reviews py-5">

    <div class="container">

        <div class="review-header">

            <h2>
                Customer Reviews
                <span>({{ $totalReviews }})</span>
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

                        {{ number_format($averageRating,1) }}

                    </div>

                    <div class="stars">

                        @for($i = 1; $i <= 5; $i++) @if($i <=round($averageRating)) <i class="fas fa-star"></i>

                            @else

                            <i class="far fa-star"></i>

                            @endif

                            @endfor

                    </div>

                    <p>

                        Based on

                        {{ $totalReviews }}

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

                            <div class="progress-bar"
                                style="width: {{ $totalReviews ? ($fiveStar / $totalReviews) * 100 : 0 }}%">
                            </div>

                        </div>

                        <strong>{{ $fiveStar }}</strong>

                    </div>

                    <div class="rating-row">

                        <span>4 ★</span>

                        <div class="progress">

                            <div class="progress-bar"
                                style="width: {{ $totalReviews ? ($fourStar / $totalReviews) * 100 : 0 }}%">
                            </div>

                        </div>

                        <strong>{{ $fourStar }}</strong>

                    </div>

                    <div class="rating-row">

                        <span>3 ★</span>

                        <div class="progress">

                            <div class="progress-bar"
                                style="width: {{ $totalReviews ? ($threeStar / $totalReviews) * 100 : 0 }}%">
                            </div>

                        </div>

                        <strong>{{ $threeStar }}</strong>
                    </div>

                    <div class="rating-row">

                        <span>2 ★</span>

                        <div class="progress">

                            <div class="progress-bar"
                                style="width: {{ $totalReviews ? ($twoStar / $totalReviews) * 100 : 0 }}%">
                            </div>

                        </div>

                        <strong>{{ $twoStar }}</strong>

                    </div>

                    <div class="rating-row">

                        <span>1 ★</span>

                        <div class="progress">

                            <div class="progress-bar"
                                style="width: {{ $totalReviews ? ($oneStar / $totalReviews) * 100 : 0 }}%">
                            </div>

                        </div>

                        <strong>{{ $oneStar }}</strong>

                    </div>

                </div>

            </div>

        </div>

        <!--==============================
        REVIEW CARDS
===============================-->

        <div class="row mt-5">

            <div class="row mt-5">

                @forelse($reviews as $review)

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="review-card">

                        {{-- User --}}

                        <div class="review-user">

                            <img src="{{ asset('assets/images/user.png') }}" alt="">

                            <div>

                                <h5>

                                    {{ $review->name ?? ($review->user->name ?? 'Guest Customer') }}

                                </h5>

                                <span>

                                    <i class="fas fa-check-circle"></i>

                                    Verified Buyer

                                </span>

                            </div>

                        </div>

                        {{-- Stars --}}

                        <div class="review-stars mt-3">

                            @for($i=1;$i<=5;$i++) @if($i <=$review->rating)

                                <i class="fas fa-star text-warning"></i>

                                @else

                                <i class="far fa-star text-warning"></i>

                                @endif

                                @endfor

                        </div>

                        {{-- Review Text --}}

                        <p class="mt-3">

                            {{ $review->review }}

                        </p>

                        {{-- Footer --}}

                        <div class="review-footer d-flex justify-content-between">

                            <span>

                                {{ $review->created_at->format('d M Y') }}

                            </span>

                            <span>

                                <i class="fas fa-star text-warning"></i>

                                {{ $review->rating }}/5

                            </span>

                        </div>

                    </div>

                </div>

                @empty

                <div class="col-12">

                    <div class="alert alert-light border text-center">

                        <i class="fa-regular fa-comments fa-2x mb-3"></i>

                        <h5>No Reviews Yet</h5>

                        <p class="mb-0">

                            Be the first customer to review this product.

                        </p>

                    </div>

                </div>

                @endforelse

            </div>

        </div>

    </div>

</section>