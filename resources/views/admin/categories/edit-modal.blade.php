<!-- Edit Category Modal -->

<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fa-solid fa-pen-to-square me-2"></i>

                    Edit Category

                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <form id="editCategoryForm" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row">

                        {{-- Category Name --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Category Name <span class="text-danger">*</span>

                            </label>

                            <input type="text" id="edit_name" name="name" class="form-control">
                        </div>



                        {{-- Slug --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Slug

                            </label>

                            <input type="text"
       id="edit_slug"
       name="slug"
       class="form-control">

                        </div>



                        {{-- Current Image --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Current Image

                            </label>

                            <br>

                            <img id="edit_preview" src="https://via.placeholder.com/120x90" class="img-thumbnail" width="120">

                        </div>



                        {{-- Change Image --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Change Image

                            </label>

                            <input type="file" class="form-control" name="image">

                        </div>



                        {{-- Status --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select
    id="edit_status"
    class="form-select"
    name="status">

    <option value="1">Active</option>

    <option value="0">Inactive</option>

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

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit" class="ad-btn gold">

                        <i class="fa-solid fa-floppy-disk me-2"></i>

                        Update Category

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>