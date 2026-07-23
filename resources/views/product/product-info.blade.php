<!-- ==========================================
PRODUCT INFO
========================================== -->

<div class="col-lg-6">

    <div class="product-info">

        <!-- Category -->

        <span class="product-category">

            {{ strtoupper($product->category->name ?? '') }}

        </span>

        <!-- Product Name -->

        <h2 class="product-title mt-2">

            {{ $product->name }}

        </h2>

        <!-- Rating -->

        <div class="product-rating mt-3 mb-3">

            @for($i=1;$i<=5;$i++) @if($i <=round($product->rating))

                <i class="fas fa-star text-warning"></i>

                @else

                <i class="far fa-star text-warning"></i>

                @endif

                @endfor

                <span class="ms-2">

    {{ number_format($product->rating,1) }}

    ({{ $product->reviews->count() }} Reviews)

</span>
        </div>

        <!-- Price -->

        <div class="product-price mb-4">

            @if($product->sale_price)

            <span class="sale-price">

                PKR {{ number_format($product->sale_price) }}

            </span>

            <span class="regular-price">

                PKR {{ number_format($product->regular_price) }}

            </span>

            @else

            <span class="sale-price">

                PKR {{ number_format($product->regular_price) }}

            </span>

            @endif

        </div>

        <!-- Short Description -->

        <p class="product-short-desc">

            {{ $product->short_description }}

        </p>

        <!-- Product Specifications -->

        <div class="product-specification mt-4">

            <table class="table table-borderless">

                <tr>

                    <th width="35%">Brand</th>

                    <td>{{ $product->brand ?? '-' }}</td>

                </tr>

                <tr>

                    <th>Category</th>

                    <td>{{ $product->category->name ?? '-' }}</td>

                </tr>

                <tr>

                    <th>Sub Category</th>

                    <td>{{ $product->subCategory->name ?? '-' }}</td>

                </tr>

                <tr>

                    <th>SKU</th>

                    <td>{{ $product->sku }}</td>

                </tr>

                <tr>

                    <th>Weight</th>

                    <td>{{ $product->weight ?? '-' }}</td>

                </tr>

                <tr>

                    <th>Made In</th>

                    <td>{{ $product->made_in ?? '-' }}</td>

                </tr>

                <tr>

                    <th>Expiry</th>

                    <td>{{ $product->expiry ?? '-' }}</td>

                </tr>

            </table>

        </div>

        <!-- Stock -->

        <div class="stock-status mt-4">

            @if($product->stock > 0)

            <span class="badge bg-success px-3 py-2">

                In Stock ({{ $product->stock }})

            </span>

            @else

            <span class="badge bg-danger px-3 py-2">

                Out Of Stock

            </span>

            @endif

        </div>

        <!-- Quantity -->

        <div class="product-quantity mt-4">

            <label class="fw-bold mb-2 d-block">

                Quantity

            </label>

            <div class="qty-box">

                <button onclick="decreaseQty()" type="button">−</button>

                <input type="text" id="qty" value="1" readonly>

                <button onclick="increaseQty()" type="button">+</button>

            </div>

        </div>

        <!-- Buttons -->

        <div class="product-buttons mt-4">

            <button class="btn-cart" id="addToCartBtn" data-product="{{ $product->id }}">

                <i class="fas fa-shopping-cart me-2"></i>

                Add To Cart

            </button>

            <button class="btn-buy">

                Buy Now

            </button>

        </div>

        <!-- Bottom Links -->

        <div class="product-links mt-4">

            <a href="#">

                <i class="far fa-heart"></i>

                Wishlist

            </a>

            <a href="#">

                <i class="fas fa-random"></i>

                Compare

            </a>

            <a href="#">

                <i class="fas fa-share-alt"></i>

                Share

            </a>

        </div>

    </div>

</div>

<script>
function increaseQty() {

    let qty = document.getElementById('qty');

    qty.value = parseInt(qty.value) + 1;

}

function decreaseQty() {

    let qty = document.getElementById('qty');

    if (parseInt(qty.value) > 1) {

        qty.value = parseInt(qty.value) - 1;

    }

}

document.getElementById('addToCartBtn').addEventListener('click', function () {

    fetch("{{ route('cart.add') }}", {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },

        body: JSON.stringify({

            product_id: this.dataset.product,
            quantity: document.getElementById('qty').value

        })

    })

    .then(res => res.json())

    .then(data => {

        if (data.status) {

            // Cart badge update
            let badge = document.getElementById('cartCount');

            badge.innerText = data.cartCount;

            badge.classList.remove('d-none');

            alert(data.message);

        } else {

            alert(data.message);

        }

    })

    .catch(error => {

        console.log(error);

    });

});
</script>