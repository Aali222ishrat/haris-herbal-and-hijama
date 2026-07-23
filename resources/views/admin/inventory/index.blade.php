@extends('admin.layout')

@section('title','Inventory')

@section('content')

<main class="ad-main">

    <div class="ad-content">

        <!-- Page Heading -->
        <div class="ad-page-head d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2>Inventory Management</h2>
                <small>Manage product stock and inventory.</small>
            </div>

            <div>
                <button class="ad-btn gold">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    Total Products : {{ $totalProducts }}
                </button>
            </div>

        </div>

        <!-- Statistics Cards -->

        <div class="row g-3 mb-4">

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon green">

                        <i class="fa-solid fa-box"></i>

                    </div>

                    <div class="label">

                        Total Products

                    </div>

                    <div class="value">

                        {{ $totalProducts }}

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon blue">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                    <div class="label">

                        In Stock

                    </div>

                    <div class="value">

                        {{ $inStock }}

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon orange">

                        <i class="fa-solid fa-triangle-exclamation"></i>

                    </div>

                    <div class="label">

                        Low Stock

                    </div>

                    <div class="value">

                        {{ $lowStock }}

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="ad-stat">

                    <div class="icon red">

                        <i class="fa-solid fa-circle-xmark"></i>

                    </div>

                    <div class="label">

                        Out Of Stock

                    </div>

                    <div class="value">

                        {{ $outOfStock }}

                    </div>

                </div>

            </div>

        </div>

        <!-- Search Card -->
        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <form method="GET" action="{{ route('admin.inventory.index') }}">

                    <div class="row">

                        <div class="col-md-10">

                            <input type="text" name="search" class="form-control"
                                placeholder="Search Product Name or SKU..." value="{{ request('search') }}">

                        </div>

                        <div class="col-md-2">

                            <button class="btn btn-success w-100">

                                <i class="fa-solid fa-magnifying-glass"></i>

                                Search

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!-- Inventory Table -->

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    Inventory List

                </h5>

                <span class="badge bg-success">

                    {{ $products->total() }} Products

                </span>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-success">

                        <tr>

                            <th>#</th>

                            <th>Image</th>

                            <th>Product</th>

                            <th>SKU</th>

                            <th>Category</th>

                            <th>Stock</th>

                            <th>Status</th>

                            <th width="120">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>

                                @if($product->thumbnail)

                                <img src="{{ asset($product->thumbnail) }}" width="55" class="rounded border">

                                @else

                                <span class="text-muted">

                                    No Image

                                </span>

                                @endif

                            </td>

                            <td>

                                <strong>

                                    {{ $product->name }}

                                </strong>

                            </td>

                            <td>

                                {{ $product->sku }}

                            </td>

                            <td>

                                {{ $product->category->name ?? '-' }}

                            </td>

                            <td>

                                {{ $product->stock }}

                            </td>

                            <td>

                                @if($product->stock == 0)

                                <span class="badge bg-danger">

                                    Out Of Stock

                                </span>

                                @elseif($product->stock <= 10) <span class="badge bg-warning text-dark">

                                    Low Stock

                                    </span>

                                    @else

                                    <span class="badge bg-success">

                                        In Stock

                                    </span>

                                    @endif

                            </td>
                            <td>

                                <button class="btn btn-sm btn-primary editStockBtn" data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}" data-stock="{{ $product->stock }}">

                                    <i class="fa-solid fa-pen"></i>

                                    Update

                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8" class="text-center">

                                No Products Found.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="mt-3">

                    {{ $products->links() }}

                </div>

            </div>

        </div>

        {{-- Search Bar yahan add karenge --}}
        {{-- Table yahan add karenge --}}

    </div>

    <div class="modal fade" id="stockModal" tabindex="-1">

        <div class="modal-dialog">

            <form id="stockForm" method="POST">

                @csrf

                @method('PUT')

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            Update Stock

                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">

                            <label class="form-label">

                                Current Stock

                            </label>

                            <input type="number" id="currentStock" class="form-control" readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Operation

                            </label>

                            <select name="operation" id="operation" class="form-select">

                                <option value="add">

                                    Add Stock (+)

                                </option>

                                <option value="remove">

                                    Remove Stock (-)

                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Quantity

                            </label>

                            <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1">

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-success">

                            Save Changes

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</main>

@push('scripts')

<script>

$('.editStockBtn').click(function(){

    let id=$(this).data('id');

    let name=$(this).data('name');

    let stock=$(this).data('stock');

    $('#productName').val(name);

    $('#currentStock').val(stock);

    $('#quantity').val(1);

    $('#operation').val('add');

    $('#stockForm').attr(
        'action',
        '/admin/inventory/'+id
    );

    $('#stockModal').modal('show');

});

</script>



@endpush

@endsection