@extends('admin.layout')

@section('title', 'Sub Categories')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="ad-page-head">

    <div>
        <h2>Sub Categories</h2>
        <small>Manage all product sub categories.</small>
    </div>

    <button class="ad-btn gold" data-bs-toggle="modal" data-bs-target="#addSubCategoryModal">

        <i class="fa-solid fa-plus"></i>

        Add Sub Category

    </button>

</div>

<div class="ad-card">

    <div class="ad-card-head d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div class="d-flex gap-2 flex-wrap">

            <input type="text" class="form-control" placeholder="Search Sub Category..." style="width:250px;">

            <select class="form-select" style="width:220px;">

                <option>All Categories</option>

                <option>Skin Care</option>

                <option>Hair Care</option>

            </select>

            <select class="form-select" style="width:180px;">

                <option>All Status</option>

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

                    <th>Category</th>

                    <th>Sub Category</th>

                    <th>Slug</th>

                    <th>Status</th>

                    <th>Created</th>

                    <th class="text-center">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($subcategories as $subcategory)

                <tr>

                    <td>

                        @if($subcategory->image)

                        <img src="{{ asset('storage/subcategories/'.$subcategory->image) }}" width="55" class="rounded">

                        @else

                        <img src="https://via.placeholder.com/55" width="55" class="rounded">

                        @endif

                    </td>

                    <td>

                        {{ $subcategory->category->name }}

                    </td>

                    <td>

                        <strong>{{ $subcategory->name }}</strong>

                    </td>

                    <td>

                        {{ $subcategory->slug }}

                    </td>

                    <td>

                        @if($subcategory->status)

                        <span class="ad-badge success">Active</span>

                        @else

                        <span class="ad-badge danger">Inactive</span>

                        @endif

                    </td>

                    <td>

                        {{ $subcategory->created_at->format('d M Y') }}

                    </td>

                    <td class="text-center">

                        <button
    class="btn btn-primary btn-sm editSubCategoryBtn"

    data-id="{{ $subcategory->id }}"
    data-category="{{ $subcategory->category_id }}"
    data-name="{{ $subcategory->name }}"
    data-description="{{ $subcategory->description }}"
    data-status="{{ $subcategory->status }}"
    data-image="{{ $subcategory->image }}"

    data-bs-toggle="modal"
    data-bs-target="#editSubCategoryModal">

    <i class="fa-solid fa-pen"></i>

</button>

                       <button
    class="btn btn-danger btn-sm deleteSubCategoryBtn"

    data-id="{{ $subcategory->id }}"
    data-name="{{ $subcategory->name }}"

    data-bs-toggle="modal"
    data-bs-target="#deleteSubCategoryModal">

    <i class="fa-solid fa-trash"></i>

</button>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-4">

                        No Sub Categories Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@include('admin.subcategories.create-modal')

@include('admin.subcategories.edit-modal')

@include('admin.subcategories.delete-modal')

@endsection

@push('scripts')

<script>

document.querySelectorAll('.editSubCategoryBtn').forEach(button => {

    button.addEventListener('click', function(){

        document.getElementById('edit_category_id').value = this.dataset.category;
        document.getElementById('edit_name').value = this.dataset.name;
        document.getElementById('edit_description').value = this.dataset.description;
        document.getElementById('edit_status').value = this.dataset.status;

        const image = this.dataset.image;

        if(image){
            document.getElementById('edit_preview').src =
                "/storage/subcategories/" + image;
        }else{
            document.getElementById('edit_preview').src =
                "https://via.placeholder.com/120x90";
        }

        document.getElementById('editSubCategoryForm').action =
            "/admin/subcategories/" + this.dataset.id;

    });

});
document.querySelectorAll('.deleteSubCategoryBtn').forEach(button => {

    button.addEventListener('click', function(){

        document.getElementById('deleteSubCategoryName').innerHTML =
            this.dataset.name;

        document.getElementById('deleteSubCategoryForm').action =
            "/admin/subcategories/" + this.dataset.id;

    });

});
</script>

@endpush