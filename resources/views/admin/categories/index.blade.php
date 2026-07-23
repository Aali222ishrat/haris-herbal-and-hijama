@extends('admin.layout')

@section('title', 'Categories')

@section('content')

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

@endif

<div class="ad-page-head">
    <div>
        <h2>Categories</h2>
        <small>Manage all product categories.</small>
    </div>

    <button class="ad-btn gold"
            data-bs-toggle="modal"
            data-bs-target="#addCategoryModal">
        <i class="fa-solid fa-plus"></i>
        Add Category
    </button>
</div>

<div class="ad-card">

    <div class="ad-card-head d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div class="d-flex gap-2 flex-wrap">

            <input
                type="text"
                class="form-control"
                placeholder="Search Category..."
                style="width:250px;">

            <select class="form-select" style="width:180px;">
                <option value="">All Status</option>
                <option>Active</option>
                <option>Inactive</option>
            </select>

        </div>

    </div>

    <div class="table-responsive mt-4">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th width="80">Image</th>

                    <th>Name</th>

                    <th>Slug</th>

                    <th width="120">Status</th>

                    <th width="180">Created</th>

                    <th width="160" class="text-center">Action</th>

                </tr>

            </thead>

           <tbody>

@forelse($categories as $category)

<tr>

    <td>

        @if($category->image)

            <img src="{{ asset('storage/categories/'.$category->image) }}"
                 width="60"
                 class="rounded">

        @else

            <img src="https://via.placeholder.com/60"
                 width="60"
                 class="rounded">

        @endif

    </td>

    <td>

        <strong>{{ $category->name }}</strong>

    </td>

    <td>

        {{ $category->slug }}

    </td>

    <td>

        @if($category->status)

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

        {{ $category->created_at->format('d M Y') }}

    </td>

    <td class="text-center">

       <button
    class="btn btn-primary btn-sm editCategoryBtn"

    data-id="{{ $category->id }}"
    data-name="{{ $category->name }}"
    data-slug="{{ $category->slug }}"
    data-description="{{ $category->description }}"
    data-status="{{ $category->status }}"

    data-bs-toggle="modal"
    data-bs-target="#editCategoryModal">

    <i class="fa-solid fa-pen"></i>

</button>

        <button
    class="btn btn-danger btn-sm deleteCategoryBtn"

    data-id="{{ $category->id }}"
    data-name="{{ $category->name }}"

    data-bs-toggle="modal"
    data-bs-target="#deleteCategoryModal">

    <i class="fa-solid fa-trash"></i>

</button>

    </td>

</tr>

@empty

<tr>

    <td colspan="6" class="text-center py-5">

        No Categories Found

    </td>

</tr>

@endforelse

</tbody>

        </table>

    </div>

</div>

{{-- Add Modal --}}
@include('admin.categories.create-modal')

{{-- Edit Modal --}}
@include('admin.categories.edit-modal')

{{-- Delete Modal --}}
@include('admin.categories.delete-modal')

@push('scripts')

<script>

document.querySelectorAll('.editCategoryBtn').forEach(button=>{

    button.addEventListener('click',function(){

        document.getElementById('edit_name').value=this.dataset.name;

        document.getElementById('edit_slug').value=this.dataset.slug;

        document.getElementById('edit_description').value=this.dataset.description;

        document.getElementById('edit_status').value=this.dataset.status;

        document.getElementById('editCategoryForm').action=
        "/admin/categories/"+this.dataset.id;

    });

});

document.querySelectorAll('.deleteCategoryBtn').forEach(button=>{

    button.addEventListener('click',function(){

        document.getElementById('deleteCategoryName').innerHTML =
            this.dataset.name;

        document.getElementById('deleteCategoryForm').action =
            "/admin/categories/" + this.dataset.id;

    });

});

</script>

@endpush

@endsection