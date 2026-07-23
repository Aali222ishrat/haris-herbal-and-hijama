<div class="modal fade" id="addProductModal" tabindex="-1">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <div class="modal-header">

                <h5>Add Product</h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="modal-body">

                    <div class="row">

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>

                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Select Category</option>

                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Sub Category --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sub Category <span class="text-danger">*</span></label>

                            <select name="sub_category_id" id="sub_category_id" class="form-select" required>

                                <option value="">Select Sub Category</option>

                            </select>
                        </div>

                        {{-- Product Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>

                            <input type="text" name="name" class="form-control" required>
                        </div>

                        {{-- SKU --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SKU</label>

                            <input type="text" name="sku" id="sku" class="form-control" placeholder="Auto Generate" readonly>
                        </div>

                        {{-- Regular Price --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Regular Price</label>

                            <input type="number" name="regular_price" class="form-control" step="0.01">
                        </div>

                        

                        {{-- Sale Price --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sale Price</label>

                            <input type="number" name="sale_price" class="form-control" step="0.01">
                        </div>

                        {{-- Stock --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock</label>

                            <input type="number" name="stock" class="form-control">
                        </div>

                        {{-- Featured --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Featured</label>

                            <select name="featured" class="form-select">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        {{-- New Arrival --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">New Arrival</label>

                            <select name="new_arrival" class="form-select">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        {{-- Best Seller --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Best Seller</label>

                            <select name="best_seller" class="form-select">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        {{-- Trending --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Trending</label>

                            <select name="trending" class="form-select">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        {{-- Thumbnail --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Thumbnail Image</label>

                            <input type="file" name="thumbnail" class="form-control">
                        </div>

                        {{-- Product Gallery Images --}}
                        <div class="col-12 mb-3">

                            <label class="form-label">

                                Product Gallery Images

                            </label>

                            <input type="file" name="gallery[]" class="form-control" multiple accept="image/*">

                            <small class="text-muted">

                                You can select multiple images.

                            </small>

                        </div>

                        {{-- Featured --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Featured</label>

                            <select name="featured" class="form-select">

                                <option value="1">Yes</option>

                                <option value="0" selected>No</option>

                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="1" selected>Active</option>

                                <option value="0">Inactive</option>

                            </select>
                        </div>

                        {{-- Short Description --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Short Description</label>

                            <textarea name="short_description" rows="3" class="form-control"></textarea>
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label">Description</label>

                            <textarea name="description" rows="6" class="form-control"></textarea>
                        </div>

                    </div>

                    <div class="row mt-3">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Brand</label>

                            <input type="text" name="brand" class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Weight</label>

                            <input type="text" name="weight" class="form-control" placeholder="100gm / 250ml">

                        </div>

                    </div>


                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Made In</label>

                            <input type="text" name="made_in" class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Expiry</label>

                            <input type="text" name="expiry" class="form-control" placeholder="24 Months">

                        </div>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            How To Use
                        </label>

                        <textarea name="how_to_use" rows="4" class="form-control"></textarea>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Benefits
                        </label>

                        <textarea name="benefits" rows="4" class="form-control"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary" data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button class="ad-btn gold">

                        Save Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>