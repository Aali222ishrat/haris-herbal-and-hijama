<style>
/*==============================
 PAYMENT METHOD
===============================*/

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-card {

    position: relative;

    display: block;
    overflow: hidden;
    align-items: center;
    gap: 18px;

    padding: 18px;

    border: 2px solid #e8e8e8;
    border-radius: 16px;

    cursor: pointer;

    transition: .35s;

    background: #fff;
}

.payment-card:hover {

    border-color: #198754;
    box-shadow: 0 12px 25px rgba(0, 0, 0, .08);
    transform: translateY(-3px);

}

/* Hide Radio */

.payment-card input[type="radio"] {

    position: absolute;
    opacity: 0;
    pointer-events: none;

}

/* Selected */

.payment-card:has(input:checked) {

    border-color: #198754;
    background: #f5fff8;

}

/* Icon */

.payment-icon {

    width: 65px;
    height: 65px;

    border-radius: 14px;

    display: flex;
    justify-content: center;
    align-items: center;

    color: #fff;
    font-size: 24px;

    flex-shrink: 0;

}

.payment-icon.cod {

    background: #198754;

}

.payment-icon.jazz {

    background: #d40072;

}

.payment-icon.easy {

    background: #00b050;

}

/* Text */

.payment-content {

    flex: 1;

}

.payment-content h6 {

    margin: 0;
    font-size: 18px;
    font-weight: 700;

}

.payment-content p {

    margin: 5px 0 0;
    color: #666;
    font-size: 14px;

}

/* Badge */

.payment-content .badge {

    font-size: 11px;

}

/* Tick */

.payment-card::after {

    content: "";

    position: absolute;

    top: 18px;
    right: 18px;

    width: 20px;
    height: 20px;

    border-radius: 50%;
    border: 2px solid #ccc;

    transition: .3s;

}

.payment-card:has(input:checked)::after {

    background: #198754;
    border-color: #198754;

    box-shadow: 0 0 0 4px #d9f7e5;

}

.payment-header {
    display: flex;
    align-items: center;
    gap: 18px;
}

.payment-extra {

    display: none;

    margin-top: 18px;

    padding-top: 18px;

    border-top: 1px solid #eee;

    animation: fade .3s ease;

}

.payment-extra.show {
    display: block;
}

@keyframes fade {

    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}

.choices {
    width: 100%;
}

.choices__list--dropdown,
.choices__list[aria-expanded] {
    margin-top: 6px;
    z-index: 9999;
}
</style>

@extends('layouts.app')

@section('title','Checkout')

@section('content')

<section class="checkout-page py-5">

    <div class="container">

        <div class="row">

            <div class="col-lg-7">

                <h3 class="mb-4">

                    Billing Details

                </h3>

                <form id="checkoutForm" action="{{ route('checkout.place') }}" method="POST"
                    enctype="multipart/form-data">


                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>

                                Full Name

                            </label>

                            <input type="text" class="form-control" name="customer_name" required>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Phone</label>

                            <div class="input-group">
                                <span class="input-group-text">+92</span>

                                <input type="tel" class="form-control" name="phone" placeholder="3001234567"
                                    pattern="[0-9]{10}" maxlength="10" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">

                            <label>

                                Email

                            </label>

                            <input type="email" class="form-control" name="email" required>

                        </div>


                        <div class="col-md-6 mb-3">
                            <label>City</label>

                            <select class="form-select" id="city" name="city" required>
                                <option value="">Loading Cities...</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">

                            <label>

                                Address

                            </label>

                            <textarea class="form-control" rows="4" name="address" required></textarea>

                        </div>

                        <div class="col-12 mb-3">

                            <label>

                                Order Notes

                            </label>

                            <textarea class="form-control" rows="3" name="notes"></textarea>

                        </div>

                        <div class="col-12 mt-3">

                            <button type="button" id="continuePayment" class="btn btn-success w-100">

                                Continue to Payment

                            </button>

                        </div>



                        <div id="paymentSection" style="display:none;margin-top:40px;">

                            <div class="payment-methods">

                                <!-- COD -->

                                <label class="payment-card">

                                    <input type="radio" name="payment_method" value="cod" checked>

                                    <div class="payment-header">

                                        <div class="payment-icon cod">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>

                                        <div class="payment-content">
                                            <h6>Cash On Delivery</h6>
                                            <p>Pay when your order arrives.</p>
                                        </div>

                                    </div>

                                </label>



                                <!-- JazzCash -->

                                <label class="payment-card">

                                    <input type="radio" name="payment_method" value="jazzcash">

                                    <div class="payment-header">

                                        <div class="payment-icon jazz">
                                            <i class="fas fa-mobile-alt"></i>
                                        </div>

                                        <div class="payment-content">

                                            <h6>JazzCash</h6>

                                            <p>Pay using JazzCash.</p>

                                        </div>

                                    </div>

                                    <div class="payment-extra" id="jazzcashFields">

                                        <div class="alert alert-light border">

                                            <strong>Send Payment To</strong><br>

                                            Number :
                                            <strong>03001234567</strong><br>

                                            Account :
                                            <strong>Haris Herbal Clinic</strong>

                                        </div>

                                        <div class="mb-3">

                                            <label>Your JazzCash Number</label>

                                            <input type="text" class="form-control jazz-field" name="account_number"
                                                disabled>

                                        </div>

                                        <div class="mb-3">

                                            <label>Account Holder</label>

                                            <input type="text" class="form-control jazz-field" name="account_holder"
                                                disabled>

                                        </div>



                                    </div>

                                </label>



                                <!-- EasyPaisa -->

                                <label class="payment-card">

                                    <input class="form-control easy-field" type="radio" name="payment_method"
                                        value="easypaisa">

                                    <div class="payment-header">

                                        <div class="payment-icon easy">
                                            <i class="fas fa-wallet"></i>
                                        </div>

                                        <div class="payment-content">
                                            <h6>EasyPaisa</h6>
                                            <p>Pay using EasyPaisa.</p>
                                        </div>

                                    </div>

                                    <div id="easypaisaFields" class="payment-extra">

                                        <div class="alert alert-light border">

                                            <strong>Send Payment To</strong><br>

                                            EasyPaisa Number :
                                            <strong>03211234567</strong><br>

                                            Account :
                                            <strong>Haris Herbal Clinic</strong>

                                        </div>

                                        <div class="mb-3">

                                            <label>Your EasyPaisa Number</label>

                                            <input type="text" class="form-control easy-field" name="account_number"
                                                disabled>

                                        </div>

                                        <div class="mb-3">

                                            <label>Account Holder</label>

                                            <input type="text" class="form-control easy-field" name="account_holder"
                                                disabled>

                                        </div>



                                    </div>



                                </label>


                                <!-- Bank -->

                                <label class="payment-card">

                                    <input type="radio" name="payment_method" value="bank">

                                    <div class="payment-header">

                                        <div class="payment-icon cod">
                                            <i class="fas fa-university"></i>
                                        </div>

                                        <div class="payment-content">
                                            <h6>Bank Transfer</h6>
                                            <p>Transfer payment through Bank.</p>
                                        </div>

                                    </div>

                                    <div class="payment-extra" id="bankFields">

                                        <div class="alert alert-light border">

                                            <strong>Meezan Bank</strong><br>

                                            Account :
                                            <strong>Haris Herbal Clinic</strong><br>

                                            Account No :
                                            <strong>12345678912345</strong>

                                        </div>

                                        <div class="mb-3">

                                            <label>Bank Name</label>

                                            <input type="text" class="form-control bank-field" name="bank_name">

                                        </div>

                                        <div class="mb-3">

                                            <label>Your Account Number</label>

                                            <input type="text" class="form-control bank-field" name="account_number">

                                        </div>

                                        <div class="mb-3">

                                            <label>Account Holder</label>

                                            <input type="text" class="form-control bank-field" name="account_holder">

                                        </div>

                                        <div class="mb-3">

                                            <label class="form-label">

                                                Upload Payment Receipt

                                            </label>

                                            <input type="file" name="payment_receipt" class="form-control bank-field"
                                                accept=".jpg,.jpeg,.png,.pdf">

                                        </div>



                                    </div>

                                </label>

                            </div>

                            <button type="submit" class="btn btn-success w-100 mt-4">

                                <i class="fas fa-check-circle me-2"></i>

                                Confirm Order

                            </button>

                        </div>

                </form>





            </div>



        </div>

        <div class="col-lg-5">

            <div class="summary-card">

                <h4>

                    Order Summary

                </h4>

                <hr>

                @php

                $total=0;

                @endphp

                @foreach($cartItems as $item)

                @php

                $total+=($item->price*$item->quantity);

                @endphp

                <div class="d-flex justify-content-between mb-2">

                    <span>

                        {{ $item->product->name }}

                        × {{ $item->quantity }}

                    </span>

                    <span>

                        PKR {{ number_format($item->price*$item->quantity) }}

                    </span>

                </div>

                @endforeach

                <hr>

                <div class="d-flex justify-content-between">

                    <strong>Total</strong>

                    <strong>

                        PKR {{ number_format($total) }}

                    </strong>

                </div>

                <hr>

                <div class="summary-card mt-4" id="paymentInfoCard" style="display:none;">

                    <h4>
                        Payment Information
                    </h4>

                    <hr>

                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-circle-info me-2"></i>
                        Please transfer the total amount to any one of the following accounts.
                    </div>

                    <!-- JazzCash -->

                    <div class="border rounded p-3 mb-3">

                        <h6 class="fw-bold text-danger">
                            <i class="fas fa-mobile-alt me-2"></i>
                            JazzCash
                        </h6>

                        <p class="mb-1">
                            <strong>Account Title:</strong>
                            Haris Herbal Clinic
                        </p>

                        <p class="mb-0">
                            <strong>Number:</strong>
                            0300-1234567
                        </p>

                    </div>

                    <!-- EasyPaisa -->

                    <div class="border rounded p-3 mb-3">

                        <h6 class="fw-bold text-success">
                            <i class="fas fa-wallet me-2"></i>
                            EasyPaisa
                        </h6>

                        <p class="mb-1">
                            <strong>Account Title:</strong>
                            Haris Herbal Clinic
                        </p>

                        <p class="mb-0">
                            <strong>Number:</strong>
                            0311-1234567
                        </p>

                    </div>

                    <!-- Bank -->

                    <div class="border rounded p-3">

                        <h6 class="fw-bold text-primary">
                            <i class="fas fa-building-columns me-2"></i>
                            Bank Transfer
                        </h6>

                        <p class="mb-1">
                            <strong>Bank:</strong>
                            Meezan Bank
                        </p>

                        <p class="mb-1">
                            <strong>Account Title:</strong>
                            Haris Herbal Clinic
                        </p>

                        <p class="mb-1">
                            <strong>Account No:</strong>
                            12345678912345
                        </p>

                        <p class="mb-0">
                            <strong>IBAN:</strong>
                            PK00MEEZ0000000000000000
                        </p>

                    </div>

                </div>





            </div>

        </div>

    </div>

    </div>

</section>

<script>
document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {

    radio.addEventListener('change', function() {

        // Hide all payment boxes
        document.querySelectorAll('.payment-extra').forEach(function(box) {

            box.classList.remove('show');

            // Disable all inputs
            box.querySelectorAll('input,select,textarea').forEach(function(input) {

                input.disabled = true;

                input.required = false;

            });

        });

        // Show selected box
        const extra = this.closest('.payment-card').querySelector('.payment-extra');

        if (extra) {

            extra.classList.add('show');

            extra.querySelectorAll('input,select,textarea').forEach(function(input) {

                input.disabled = false;

                input.required = true;

            });

        }

    });

});

// Run once when page loads
document.querySelector('input[name="payment_method"]:checked').dispatchEvent(new Event('change'));


document.addEventListener("DOMContentLoaded", async function() {

    const citySelect = document.getElementById("city");

    try {

        const response = await fetch("https://countriesnow.space/api/v0.1/countries/cities", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                country: "Pakistan"
            })

        });

        const result = await response.json();

        citySelect.innerHTML = '<option value="">Select City</option>';

        if (result.data) {

            result.data.sort().forEach(city => {

                citySelect.innerHTML += `<option value="${city}">${city}</option>`;

            });

        }

    } catch (error) {

        citySelect.innerHTML = '<option value="">Unable to load cities</option>';

        console.error(error);

    }

});

document.getElementById('continuePayment').addEventListener('click', function() {

    const form = document.getElementById('checkoutForm');

    // HTML5 validation
    if (!form.checkValidity()) {

        form.reportValidity();

        return;
    }

    Swal.fire({

        icon: 'success',

        title: 'Billing Details Completed',

        text: 'Please continue with your payment.',

        confirmButtonText: 'Continue',

        confirmButtonColor: '#198754'

    }).then((result) => {

        if (result.isConfirmed) {

            document.getElementById('paymentSection').style.display = 'block';
            document.getElementById('paymentInfoCard').style.display = 'block';

            document.getElementById('paymentSection').scrollIntoView({

                behavior: 'smooth',

                block: 'start'

            });

            document.getElementById('continuePayment').style.display = 'none';

        }

    });

});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection