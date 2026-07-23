@extends('layouts.app')

@section('title','Shopping Cart')

@section('content')

<section class="cart-page py-5">

    <div class="container">

        <div class="row">

            <!-- ===========================
                    CART ITEMS
            ============================ -->

            <div class="col-lg-8">

                <h2 class="mb-4">

                    Shopping Cart

                </h2>

                @forelse($cartItems as $item)

                @php

                $product = $item->product;

                $image = $product->images->first();

                $price = $item->price;

                @endphp

                <div class="cart-card mb-4 cart-item" data-id="{{ $item->id }}" data-price="{{ $price }}">

                    <div class="row align-items-center">

                        <!-- Image -->

                        <div class="col-md-3">

                            @if($image)

                            <img src="{{ asset('storage/products/gallery/'.$image->image) }}"
                                class="img-fluid cart-image">

                            @else

                            <img src="https://placehold.co/300x300?text=No+Image" class="img-fluid cart-image">

                            @endif

                        </div>

                        <!-- Details -->

                        <div class="col-md-5">

                            <h5>

                                {{ $product->name }}

                            </h5>

                            <p class="text-muted mb-1">

                                SKU : {{ $product->sku }}

                            </p>

                            <p class="text-success fw-bold">

                                PKR {{ number_format($price) }}

                            </p>

                        </div>

                        <!-- Quantity -->

                        <div class="col-md-2">

                            <div class="qty-box">

                                <button class="qty-minus" data-id="{{ $item->id }}">

                                    -

                                </button>

                                <input type="text" class="cart-qty" id="qty{{ $item->id }}"
                                    value="{{ $item->quantity }}" readonly>

                                <button class="qty-plus" data-id="{{ $item->id }}">

                                    +

                                </button>

                            </div>

                        </div>

                        <!-- Total -->

                        <div class="col-md-2 text-end">

                            <h5 id="total{{ $item->id }}">

                                PKR {{ number_format($price * $item->quantity) }}

                            </h5>

                            <button class="btn btn-link text-danger remove-item" data-id="{{ $item->id }}">

                                <i class="fas fa-trash"></i>

                            </button>

                        </div>

                    </div>

                </div>

                @empty

                <div class="alert alert-warning">

                    Your cart is empty.

                </div>

                @endforelse

            </div>

            <!-- ===========================
                    ORDER SUMMARY
            ============================ -->

            <div class="col-lg-4">

                <div class="summary-card">

                    <h4 class="mb-4">

                        Order Summary

                    </h4>

                    @php

                    $subtotal = 0;

                    foreach($cartItems as $item){

                    $subtotal += ($item->price * $item->quantity);
                    }

                    @endphp

                    <div class="summary-row">

                        <span>Subtotal</span>

                        <span id="cartSubtotal">

                            PKR {{ number_format($subtotal) }}

                        </span>
                    </div>

                    <div class="summary-row">

                        <span>Shipping</span>

                        <span>

                            Free

                        </span>

                    </div>

                    <hr>

                    <div class="summary-row total">

                        <span>Total</span>

                        <span id="cartTotal">

                            PKR {{ number_format($subtotal) }}

                        </span>

                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-success w-100 mt-4">

                        Proceed To Checkout

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<script>
const token = "{{ csrf_token() }}";

// ======================================
// UPDATE CART
// ======================================

async function updateCart(cartId, qty) {

    const response = await fetch("/cart/update/" + cartId, {

        method: "PATCH",

        headers: {

            "Content-Type": "application/json",

            "X-CSRF-TOKEN": token

        },

        body: JSON.stringify({

            quantity: qty

        })

    });

    return await response.json();

}

// ======================================
// PLUS
// ======================================

document.querySelectorAll(".qty-plus").forEach(btn => {

    btn.addEventListener("click", async function() {

        let id = this.dataset.id;

        let qtyInput = document.getElementById("qty" + id);

        let qty = parseInt(qtyInput.value) + 1;

        let res = await updateCart(id, qty);

        if (res.status) {

            location.reload();

        } else {

            alert(res.message);

        }

    });

});

// ======================================
// MINUS
// ======================================

document.querySelectorAll(".qty-minus").forEach(btn => {

    btn.addEventListener("click", async function() {

        let id = this.dataset.id;

        let qtyInput = document.getElementById("qty" + id);

        let qty = parseInt(qtyInput.value);

        if (qty == 1) return;

        qty--;

        let res = await updateCart(id, qty);

        if (res.status) {

            location.reload();

        } else {

            alert(res.message);

        }

    });

});

// ======================================
// REMOVE
// ======================================

document.querySelectorAll(".remove-item").forEach(btn => {

    btn.addEventListener("click", async function() {

        if (!confirm("Remove this product from cart?")) {

            return;

        }

        let id = this.dataset.id;

        const response = await fetch("/cart/remove/" + id, {

            method: "DELETE",

            headers: {

                "Content-Type": "application/json",

                "X-CSRF-TOKEN": token

            }

        });

        let res = await response.json();

        if (res.status) {

            location.reload();

        }

    });

});
</script>

@endsection