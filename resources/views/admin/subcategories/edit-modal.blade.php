<!-- Edit Sub Category Modal -->

<div class="modal fade" id="editSubCategoryModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fa-solid fa-pen-to-square me-2"></i>

                    Edit Sub Category

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <form id="editSubCategoryForm"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row">

                        {{-- Parent Category --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Parent Category
                                <span class="text-danger">*</span>

                            </label>

                            <select
                                id="edit_category_id"
                                name="category_id"
                                class="form-select">

                                <option value="">Select Category</option>

@foreach($categories as $category)

<option value="{{ $category->id }}">

    {{ $category->name }}

</option>

@endforeach

                            </select>

                        </div>



                        {{-- Sub Category Name --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Sub Category Name
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                id="edit_name"
                                name="name"
                                class="form-control">

                        </div>



                        {{-- Current Image --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Current Image

                            </label>

                            <br>

                            <img id="edit_preview"
                                 src="https://via.placeholder.com/120x90"
                                 class="img-thumbnail"
                                 width="120">

                        </div>



                        {{-- Change Image --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Change Image

                            </label>

                            <input
                                type="file"
                                name="image"
                                class="form-control">

                        </div>



                        {{-- Status --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select
                                id="edit_status"
                                name="status"
                                class="form-select">

                                <option value="1">

                                    Active

                                </option>

                                <option value="0">

                                    Inactive

                                </option>

                            </select>

                        </div>



                        {{-- Description --}}

                        <div class="col-12">

                            <label class="form-label">

                                Description

                            </label>

                            <textarea
                                id="edit_description"
                                name="description"
                                rows="5"
                                class="form-control"></textarea>

                        </div>

                    </div>

                </div>



                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="ad-btn gold">

                        <i class="fa-solid fa-floppy-disk me-2"></i>

                        Update Sub Category

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>