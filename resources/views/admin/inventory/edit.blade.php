@extends('admin.layout')

@section('title','Update Stock')

@section('content')

<main class="ad-main">

<div class="ad-content">

<div class="card shadow-sm">

<div class="card-header">

<h4>Update Stock</h4>

</div>

<div class="card-body">

<form action="{{ route('admin.inventory.update',$product->id) }}"
      method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label class="form-label">

Product

</label>

<input type="text"
       class="form-control"
       value="{{ $product->name }}"
       readonly>

</div>

<div class="mb-3">

<label class="form-label">

Current Stock

</label>

<input type="number"
       class="form-control"
       name="stock"
       value="{{ $product->stock }}">

</div>

<button class="btn btn-success">

<i class="fa-solid fa-floppy-disk"></i>

Save Changes

</button>

<a href="{{ route('admin.inventory.index') }}"
   class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</main>

@endsection