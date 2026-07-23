<!-- ==========================================
PRODUCT GALLERY
========================================== -->

<div class="col-lg-6">

    <div class="product-gallery d-flex">

        {{-- Left Thumbnails --}}

        <div class="thumbnail-images me-3">

            @foreach($product->images as $image)

                <img
                    src="{{ asset('storage/products/gallery/'.$image->image) }}"
                    class="thumb-image"
                    onclick="changeImage(this)"
                    alt="{{ $product->name }}">

            @endforeach

        </div>

        {{-- Main Image --}}

        <div class="main-image shadow-sm rounded flex-grow-1">

            @php
                $mainImage = $product->images->first();
            @endphp

            @if($mainImage)

                <img
                    id="mainProductImage"
                    src="{{ asset('storage/products/gallery/'.$mainImage->image) }}"
                    alt="{{ $product->name }}">

            @else

                <img
                    id="mainProductImage"
                    src="https://placehold.co/600x600?text=No+Image"
                    alt="No Image">

            @endif

        </div>

    </div>

</div>

{{-- Gallery Script --}}

<script>

function changeImage(image){

    document.getElementById('mainProductImage').src = image.src;

}

</script>