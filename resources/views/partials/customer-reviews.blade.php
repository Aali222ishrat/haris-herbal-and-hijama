<section class="testimonial-section py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="eyebrow">
                Customer Reviews
            </span>

            <h2 class="section-title">
                What Our Happy Customers Say
            </h2>

            <p class="text-muted">
                Trusted by customers across Pakistan for quality herbal products.
            </p>

        </div>

        @if($customerReviews->count())

        <div class="swiper testimonialSwiper">

            <div class="swiper-wrapper">

                @foreach($customerReviews as $review)

                <div class="swiper-slide">

                    <div class="testimonial-card">

                        <div class="quote-icon">

                            <i class="fas fa-quote-right"></i>

                        </div>

                        <div class="testimonial-stars">

                            @for($i=1;$i<=5;$i++) @if($i <=$review->rating)

                                <i class="fas fa-star"></i>

                                @else

                                <i class="far fa-star"></i>

                                @endif

                                @endfor

                        </div>

                        <p class="testimonial-text">

                            "{{ $review->review }}"

                        </p>

                        <div class="testimonial-footer">

                            <div class="avatar">

                                {{ strtoupper(substr($review->name,0,1)) }}

                            </div>

                            <div>

                                <h5>

                                    {{ $review->name }}

                                </h5>

                                <span>

                                    {{ $review->product->name }}

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            <div class="swiper-pagination mt-4"></div>

        </div>

        @else

        <div class="text-center">

            <h5>No customer reviews available yet.</h5>

        </div>

        @endif

    </div>

</section>

<style>
.testimonial-section {

    background: #f7fbf8;

    overflow: hidden;

}

.testimonial-card {

    background: #fff;

    padding: 35px;

    border-radius: 24px;

    position: relative;

    overflow: hidden;

    height: 100%;

    box-shadow: 0 15px 45px rgba(0, 0, 0, .08);

    transition: .4s;

    border: 1px solid #edf2ed;

}

.testimonial-card:hover {

    transform: translateY(-10px);

    box-shadow: 0 25px 55px rgba(0, 0, 0, .15);

}

.quote-icon {

    position: absolute;

    right: 25px;

    top: 20px;

    font-size: 48px;

    color: #1f6b46;

    opacity: .08;

}

.testimonial-stars {

    margin-bottom: 20px;

}

.testimonial-stars i {

    color: #ffc107;

    font-size: 18px;

    margin-right: 2px;

}

.testimonial-text {

    font-size: 15px;

    line-height: 30px;

    color: #666;

    min-height: 140px;

    margin-bottom: 30px;

}

.testimonial-footer {

    display: flex;

    align-items: center;

    gap: 15px;

    border-top: 1px solid #eee;

    padding-top: 20px;

}

.avatar {

    width: 60px;

    height: 60px;

    border-radius: 50%;

    background: linear-gradient(135deg, #1f6b46, #4caf50);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 22px;

    font-weight: 700;

    color: #fff;

    flex-shrink: 0;

}

.testimonial-footer h5 {

    margin: 0;

    font-size: 18px;

    font-weight: 700;

    color: #194d33;

}

.testimonial-footer span {

    font-size: 14px;

    color: #888;

}

.swiper {

    padding-bottom: 60px;

}

.swiper-pagination-bullet {

    width: 12px;

    height: 12px;

    opacity: 1;

    background: #c8d8cf;

}

.swiper-pagination-bullet-active {

    background: #1f6b46;

    width: 30px;

    border-radius: 20px;

}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {

    new Swiper(".testimonialSwiper", {

        loop: true,

        speed: 900,

        spaceBetween: 30,

        autoplay: {

            delay: 3500,

            disableOnInteraction: false,

        },

        pagination: {

            el: ".swiper-pagination",

            clickable: true,

        },

        breakpoints: {

            0: {

                slidesPerView: 1,

            },

            768: {

                slidesPerView: 2,

            },

            1200: {

                slidesPerView: 3,

            }

        }

    });

});
</script>