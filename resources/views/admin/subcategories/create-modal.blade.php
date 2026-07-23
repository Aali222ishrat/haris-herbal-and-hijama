<!-- Add Sub Category Modal -->

<div class="modal fade" id="addSubCategoryModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fa-solid fa-layer-group me-2"></i>

                    Add New Sub Category

                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            </div>


            <form action="{{ route('admin.subcategories.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                @csrf

                <div class="modal-body">

                    <div class="row">

                        {{-- Parent Category --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Parent Category
                                <span class="text-danger">*</span>

                            </label>

                            <select name="category_id" class="form-select">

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

                            <input type="text" name="name" class="form-control" placeholder="Enter Sub Category Name">

                        </div>


                        {{-- Image --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Image

                            </label>

                            <input type="file" name="image" class="form-control">

                        </div>


                        {{-- Status --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select name="status" class="form-select">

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

                            <textarea name="description" rows="5" class="form-control"
                                placeholder="Write Sub Category Description..."></textarea>

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit" class="ad-btn gold">

                        <i class="fa-solid fa-floppy-disk me-2"></i>

                        Save Sub Category

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>