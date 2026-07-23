@extends('admin.layout')

@section('title','Products')

@section('content')

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="ad-page-head">

    <div>

        <h2>Products</h2>

        <small>Manage all products.</small>

    </div>

    <button class="ad-btn gold" data-bs-toggle="modal" data-bs-target="#addProductModal">

        <i class="fa-solid fa-plus"></i>

        Add Product

    </button>

</div>

</div> {{-- ad-page-head khatam --}}
<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form method="GET" action="{{ route('admin.products.index') }}">

            <div class="row align-items-end">

                <!-- Search -->
                <div class="col-lg-5">

                    <label class="form-label">Search</label>

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search Product / SKU"
                        value="{{ request('search') }}">

                </div>

                <!-- Category -->
                <div class="col-lg-2">

                    <label class="form-label">Category</label>

                    <select name="category" class="form-select">

                        <option value="">All</option>

                        @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ request('category')==$category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- Status -->
                <div class="col-lg-2">

                    <label class="form-label">Status</label>

                    <select name="status" class="form-select">

                        <option value="">All</option>

                        <option value="1" {{ request('status')=='1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ request('status')=='0' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

                <!-- More Filters -->
                <div class="col-lg-2">

                    <div class="dropdown w-100">

                        <button
                            class="btn btn-outline-success dropdown-toggle w-100"
                            type="button"
                            data-bs-toggle="dropdown">

                            <i class="fa-solid fa-sliders"></i>

                            More Filters

                        </button>

                        <div class="dropdown-menu p-3 shadow" style="min-width:270px;">

                            <label class="mb-1">
                                Featured
                            </label>

                            <select name="featured" class="form-select mb-3">

                                <option value="">All</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>

                            </select>

                            <label class="mb-1">
                                Trending
                            </label>

                            <select name="trending" class="form-select mb-3">

                                <option value="">All</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>

                            </select>

                            <label class="mb-1">
                                New Arrival
                            </label>

                            <select name="new_arrival" class="form-select mb-3">

                                <option value="">All</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>

                            </select>

                            <label class="mb-1">
                                Best Seller
                            </label>

                            <select name="best_seller" class="form-select mb-3">

                                <option value="">All</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>

                            </select>

                        </div>

                    </div>

                </div>

                <!-- Buttons -->
                <div class="col-lg-1 d-grid">

                    <button class="btn btn-success mb-2">

                        <i class="fa-solid fa-filter"></i>

                    </button>

                    <a href="{{ route('admin.products.index') }}"
                        class="btn btn-secondary">

                        <i class="fa-solid fa-rotate-left"></i>

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>


<div class="ad-card">

    <div class="table-responsive">

        <div class="ad-card">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th width="80">Image</th>

                            <th>Product</th>

                            <th>Category</th>

                            <th>Sub Category</th>

                            <th>Price</th>

                            <th>Rating</th>

                            <th>Stock</th>

                            <th>Status</th>

                            <th width="150">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                        <tr>

                            <td>

                                @if($product->thumbnail)

                                <img src="{{ asset('storage/products/'.$product->thumbnail) }}" width="55"
                                    class="rounded">

                                @else

                                <img src="https://via.placeholder.com/55" width="55" class="rounded">

                                @endif

                            </td>

                            <td>

                                <strong>{{ $product->name }}</strong>

                                <br>

                                <small>{{ $product->sku }}</small>

                            </td>

                            <td>

                                {{ $product->category->name }}

                            </td>

                            <td>

                                {{ $product->subCategory->name }}

                            </td>

                            <td>
                                Rs. {{ number_format($product->regular_price) }}
                            </td>

                            <td>
                                ⭐ {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                                <br>
                                <small>{{ $product->reviews_count }} Reviews</small>
                            </td>

                            <td>
                                {{ $product->stock }}
                            </td>

                            <td>

                                @if($product->status)

                                <span class="ad-badge success">Active</span>

                                @else

                                <span class="ad-badge danger">Inactive</span>

                                @endif

                            </td>

                            <td>

                                <button class="btn btn-primary btn-sm editProductBtn" data-id="{{ $product->id }}"
                                    data-category="{{ $product->category_id }}"
                                    data-subcategory="{{ $product->sub_category_id }}" data-name="{{ $product->name }}"
                                    data-sku="{{ $product->sku }}" data-price="{{ $product->regular_price }}"
                                    data-rating="{{ number_format($product->reviews_avg_rating ?? 0, 1) }}"
                                    data-reviews="{{ $product->reviews_count }}" data-sale="{{ $product->sale_price }}"
                                    data-stock="{{ $product->stock }}" data-featured="{{ $product->featured }}"
                                    data-new="{{ $product->new_arrival }}" data-best="{{ $product->best_seller }}"
                                    data-trending="{{ $product->trending }}" data-status="{{ $product->status }}"
                                    data-short="{{ $product->short_description }}"
                                    data-description="{{ $product->description }}"
                                    data-thumbnail="{{ $product->thumbnail }}" data-gallery='@json($product->images)'
                                    data-bs-toggle="modal" data-bs-target="#editProductModal"
                                    data-brand="{{ $product->brand }}" data-weight="{{ $product->weight }}"
                                    data-made_in="{{ $product->made_in }}" data-expiry="{{ $product->expiry }}"
                                    data-how_to_use="{{ $product->how_to_use }}"
                                    data-benefits="{{ $product->benefits }}">


                                    <i class="fa-solid fa-pen"></i>

                                </button>

                                <button class="btn btn-danger btn-sm deleteProductBtn" data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}" data-bs-toggle="modal"
                                    data-bs-target="#deleteProductModal">

                                    <i class="fa-solid fa-trash"></i>

                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="9" class="text-center">

                                No Products Found

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @include('admin.products.create-modal')

        @include('admin.products.edit-modal')

        @include('admin.products.delete-modal')

        @endsection

        @push('scripts')

        <script>
        // ===============================
        // CREATE PRODUCT
        // ===============================

        document.getElementById('category_id').addEventListener('change', function() {

            let categoryId = this.value;

            let subCategory = document.getElementById('sub_category_id');

            subCategory.innerHTML = '<option>Loading...</option>';

            // ===== AUTO SKU GENERATE =====

            let categoryName = this.options[this.selectedIndex].text;

            let prefix = categoryName
                .replace(/[^a-zA-Z]/g, '')
                .substring(0, 4)
                .toUpperCase();

            document.getElementById('sku').value = 'HH-' + prefix + '-XXXX';

            fetch('/admin/get-subcategories/' + categoryId)

                .then(response => response.json())

                .then(data => {

                    let options = '<option value="">Select Sub Category</option>';

                    data.forEach(function(item) {

                        options += `<option value="${item.id}">${item.name}</option>`;

                    });

                    subCategory.innerHTML = options;

                });

        });


        // ===============================
        // EDIT PRODUCT
        // ===============================

        document.querySelectorAll('.editProductBtn').forEach(button => {

            button.addEventListener('click', async function() {

                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_sku').value = this.dataset.sku;
                document.getElementById('edit_price').value = this.dataset.price;
                document.getElementById('edit_rating').value = this.dataset.rating;
                document.getElementById('edit_reviews').value = this.dataset.reviews;
                document.getElementById('edit_sale_price').value = this.dataset.sale;
                document.getElementById('edit_stock').value = this.dataset.stock;

                document.getElementById('edit_featured').value = this.dataset.featured;
                document.getElementById('edit_new_arrival').value = this.dataset.new;
                document.getElementById('edit_best_seller').value = this.dataset.best;
                document.getElementById('edit_trending').value = this.dataset.trending;
                document.getElementById('edit_status').value = this.dataset.status;

                document.getElementById('edit_short_description').value = this.dataset.short;
                document.getElementById('edit_description').value = this.dataset.description;

                document.getElementById('edit_brand').value = this.dataset.brand;

                document.getElementById('edit_weight').value = this.dataset.weight;

                document.getElementById('edit_made_in').value = this.dataset.made_in;

                document.getElementById('edit_expiry').value = this.dataset.expiry;

                document.getElementById('edit_how_to_use').value = this.dataset.how_to_use;

                document.getElementById('edit_benefits').value = this.dataset.benefits;

                document.getElementById('edit_category_id').value = this.dataset.category;

                document.getElementById('editProductForm').action =
                    "/admin/products/" + this.dataset.id;

                // Thumbnail

                if (this.dataset.thumbnail) {

                    document.getElementById('edit_thumbnail_preview').src =
                        "/storage/products/" + this.dataset.thumbnail;

                } else {

                    document.getElementById('edit_thumbnail_preview').src =
                        "https://via.placeholder.com/120";

                }

                // Gallery


                document.getElementById('galleryContainer').innerHTML = "";

                // Load Sub Categories

                const response = await fetch('/admin/get-subcategories/' + this.dataset.category);

                const data = await response.json();

                let options = '';

                data.forEach(function(item) {

                    options += `<option value="${item.id}">${item.name}</option>`;

                });

                document.getElementById('edit_sub_category_id').innerHTML = options;

                document.getElementById('edit_sub_category_id').value =
                    this.dataset.subcategory;

            });

        });


        // ===============================
        // DELETE PRODUCT
        // ===============================

        document.querySelectorAll('.deleteProductBtn').forEach(button => {

            button.addEventListener('click', function() {

                document.getElementById('deleteProductName').innerHTML =
                    this.dataset.name;

                document.getElementById('deleteProductForm').action =
                    "/admin/products/" + this.dataset.id;

            });

        });
        </script>









        @endpush