<div class="modal fade" id="editProductModal" tabindex="-1">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Edit Product
                </h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <form id="editProductForm" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row">

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">

                            <label>Category</label>

                            <select id="edit_category_id" name="category_id" class="form-select">

                                @foreach($categories as $category)

                                <option value="{{ $category->id }}">

                                    {{ $category->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Sub Category --}}
                        <div class="col-md-6 mb-3">

                            <label>Sub Category</label>

                            <select id="edit_sub_category_id" name="sub_category_id" class="form-select">

                            </select>

                        </div>

                        {{-- Name --}}
                        <div class="col-md-6 mb-3">

                            <label>Product Name</label>

                            <input id="edit_name" type="text" name="name" class="form-control">

                        </div>

                        {{-- SKU --}}
                        <div class="col-md-6 mb-3">

                            <label>SKU</label>

                            <input type="text" name="sku" id="edit_sku" class="form-control" readonly>

                        </div>

                        {{-- Price --}}
                        <div class="col-md-4 mb-3">

                            <label>Regular Price</label>

                            <input id="edit_price" type="number" name="regular_price" class="form-control">

                        </div>

                       

                        {{-- Sale Price --}}
                        <div class="col-md-4 mb-3">

                            <label>Sale Price</label>

                            <input id="edit_sale_price" type="number" name="sale_price" class="form-control">

                        </div>

                        {{-- Stock --}}
                        <div class="col-md-4 mb-3">

                            <label>Stock</label>

                            <input id="edit_stock" type="number" name="stock" class="form-control">

                        </div>

                        {{-- Thumbnail --}}
                        <div class="col-md-6">

                            <label>Current Image</label>

                            <br>

                            <img id="edit_thumbnail_preview" width="120" class="img-thumbnail">

                        </div>

                        {{-- Current Gallery Images --}}

                        <div class="col-12 mt-4">

                            <label class="form-label fw-bold">
                                Product Gallery
                            </label>

                            <div class="row" id="galleryContainer">

                            </div>

                        </div>

                        {{-- Add More Gallery Images --}}

                        <div class="col-12 mt-3">

                            <label class="form-label">

                                Add More Images

                            </label>

                            <input type="file" name="gallery[]" multiple class="form-control">

                        </div>

                        <div class="col-md-6">

                            <label>Change Image</label>

                            <input type="file" name="thumbnail" class="form-control">

                        </div>

                        {{-- Featured --}}
                        <div class="col-md-3 mt-3">

                            <label>Featured</label>

                            <select id="edit_featured" name="featured" class="form-select">

                                <option value="1">Yes</option>

                                <option value="0">No</option>

                            </select>

                        </div>

                        {{-- New Arrival --}}
                        <div class="col-md-3 mt-3">

                            <label>New Arrival</label>

                            <select id="edit_new_arrival" name="new_arrival" class="form-select">

                                <option value="1">Yes</option>

                                <option value="0">No</option>

                            </select>

                        </div>

                        {{-- Best Seller --}}
                        <div class="col-md-3 mt-3">

                            <label>Best Seller</label>

                            <select id="edit_best_seller" name="best_seller" class="form-select">

                                <option value="1">Yes</option>

                                <option value="0">No</option>

                            </select>

                        </div>

                        {{-- Trending --}}
                        <div class="col-md-3 mt-3">

                            <label>Trending</label>

                            <select id="edit_trending" name="trending" class="form-select">

                                <option value="1">Yes</option>

                                <option value="0">No</option>

                            </select>

                        </div>

                        {{-- Status --}}
                        <div class="col-md-3 mt-3">

                            <label>Status</label>

                            <select id="edit_status" name="status" class="form-select">

                                <option value="1">Active</option>

                                <option value="0">Inactive</option>

                            </select>

                        </div>

                        {{-- Short Description --}}
                        <div class="col-12 mt-3">

                            <label>Short Description</label>

                            <textarea id="edit_short_description" name="short_description" rows="3"
                                class="form-control"></textarea>

                        </div>

                        {{-- Description --}}
                        <div class="col-12 mt-3">

                            <label>Description</label>

                            <textarea id="edit_description" name="description" rows="6" class="form-control"></textarea>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Brand</label>
                            <input type="text" name="brand" id="edit_brand" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Weight</label>
                            <input type="text" name="weight" id="edit_weight" class="form-control">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Made In</label>
                            <input type="text" name="made_in" id="edit_made_in" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Expiry</label>
                            <input type="text" name="expiry" id="edit_expiry" class="form-control">
                        </div>

                    </div>

                    <div class="mb-3">

                        <label>How To Use</label>

                        <textarea name="how_to_use" id="edit_how_to_use" rows="4" class="form-control"></textarea>

                    </div>

                    <div class="mb-3">

                        <label>Benefits</label>

                        <textarea name="benefits" id="edit_benefits" rows="4" class="form-control"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary" data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button class="ad-btn gold">

                        Update Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>