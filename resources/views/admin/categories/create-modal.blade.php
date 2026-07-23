<!-- Add Category Modal -->

<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fa-solid fa-folder-plus me-2"></i>

                    Add New Category

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="modal-body">

                    <div class="row">

                        {{-- Category Name --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Category Name <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter Category Name">

                        </div>



                        {{-- Slug --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Slug

                            </label>

                            <input type="text"
                                   name="slug"
                                   class="form-control"
                                   placeholder="Auto Generated">

                        </div>



                        {{-- Image --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Category Image

                            </label>

                            <input type="file"
                                   class="form-control"
                                   name="image">

                        </div>



                        {{-- Status --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select class="form-select"
                                    name="status">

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
                                    name="description"
                                    rows="5"
                                    class="form-control"
                                    placeholder="Write Category Description..."></textarea>

                        </div>

                    </div>

                </div>



                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="ad-btn gold">

                        <i class="fa-solid fa-floppy-disk me-2"></i>

                        Save Category

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>