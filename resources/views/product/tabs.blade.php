<!-- ==========================================
PRODUCT TABS
========================================== -->

<section class="product-tabs-section py-5">

    <div class="container">

        <ul class="nav product-tabs mb-5">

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

                    <div class="col-lg-7">

                        <h3 class="mb-4">

                            Product Description

                        </h3>

                        <div class="product-description">

                            {!! nl2br(e($product->description)) !!}

                        </div>

                    </div>

                    <div class="col-lg-5 text-center">

                        @php
                            $image = $product->images->first();
                        @endphp

                        @if($image)

                        <img
                            src="{{ asset('storage/products/gallery/'.$image->image) }}"
                            class="img-fluid description-image">

                        @endif

                    </div>

                </div>

            </div>



            <!-- HOW TO USE -->

            <div class="tab-pane fade"
                 id="howtouse">

                <h3 class="mb-4">

                    How To Use

                </h3>

                <div class="product-how-use">

                    {!! nl2br(e($product->how_to_use)) !!}

                </div>

                @if($product->benefits)

                <div class="benefits-box mt-5">

                    <h4 class="mb-3">

                        Benefits

                    </h4>

                    <div>

                        {!! nl2br(e($product->benefits)) !!}

                    </div>

                </div>

                @endif

            </div>



            <!-- FAQ -->

            <div class="tab-pane fade" id="faq">

    @if($product->faqs->count())

        <div class="accordion" id="faqAccordion">

            @foreach($product->faqs as $faq)

                <div class="accordion-item {{ !$loop->first ? 'mt-3' : '' }}">

                    <h2 class="accordion-header">

                        <button class="accordion-button {{ !$loop->first ? 'collapsed' : '' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq{{ $faq->id }}">

                            {{ $faq->question }}

                        </button>

                    </h2>

                    <div id="faq{{ $faq->id }}"
                         class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            {!! nl2br(e($faq->answer)) !!}

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="alert alert-light text-center">
            No FAQs available for this product.
        </div>

    @endif

</div>
        </div>

    </div>

</section>