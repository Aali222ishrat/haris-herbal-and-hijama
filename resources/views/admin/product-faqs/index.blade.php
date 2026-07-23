@extends('admin.layout')

@section('title','Product FAQs')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button class="btn-close" data-bs-dismiss="alert"></button>

</div>
@endif


<div class="ad-page-head">

    <div>

        <h2>Product FAQs</h2>

        <small>Manage Product FAQs</small>

    </div>

    <button
        class="ad-btn gold"
        data-bs-toggle="modal"
        data-bs-target="#addFaqModal">

        <i class="fa-solid fa-plus"></i>

        Add FAQ

    </button>

</div>



<div class="ad-card">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>#</th>

<th>Product</th>

<th>Question</th>

<th>Status</th>

<th width="140">Action</th>

</tr>

</thead>

<tbody>

@forelse($faqs as $faq)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $faq->product->name }}</td>

<td>{{ $faq->question }}</td>

<td>

@if($faq->status)

<span class="ad-badge success">

Active

</span>

@else

<span class="ad-badge danger">

Inactive

</span>

@endif

</td>

<td>

<button
class="btn btn-primary btn-sm editFaqBtn"

data-id="{{ $faq->id }}"

data-product="{{ $faq->product_id }}"

data-question="{{ $faq->question }}"

data-answer="{{ $faq->answer }}"

data-status="{{ $faq->status }}"

data-bs-toggle="modal"

data-bs-target="#editFaqModal">

<i class="fa fa-pen"></i>

</button>

<button

class="btn btn-danger btn-sm deleteFaqBtn"

data-id="{{ $faq->id }}"

data-question="{{ $faq->question }}"

data-bs-toggle="modal"

data-bs-target="#deleteFaqModal">

<i class="fa fa-trash"></i>

</button>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

No FAQ Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>


@include('admin.product-faqs.create-modal')

@include('admin.product-faqs.edit-modal')

@include('admin.product-faqs.delete-modal')

@endsection
@push('scripts')
<script>
    // ===============================
// EDIT FAQ
// ===============================

document.querySelectorAll('.editFaqBtn').forEach(button => {

    button.addEventListener('click', function(){

        document.getElementById('edit_product_id').value =
            this.dataset.product;

        document.getElementById('edit_question').value =
            this.dataset.question;

        document.getElementById('edit_answer').value =
            this.dataset.answer;

        document.getElementById('edit_status').value =
            this.dataset.status;

        document.getElementById('editFaqForm').action =
            "/admin/product-faqs/" + this.dataset.id;

    });

});


// ===============================
// DELETE FAQ
// ===============================

document.querySelectorAll('.deleteFaqBtn').forEach(button => {

    button.addEventListener('click', function(){

        document.getElementById('deleteFaqQuestion').innerHTML =
            this.dataset.question;

        document.getElementById('deleteFaqForm').action =
            "/admin/product-faqs/" + this.dataset.id;

    });

});
    </script>