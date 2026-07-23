<div class="modal fade" id="addFaqModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.product-faqs.store') }}" method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Add Product FAQ
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        {{-- Product --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Product
                            </label>

                            <select
                                name="product_id"
                                class="form-select"
                                required>

                                <option value="">
                                    Select Product
                                </option>

                                @foreach($products as $product)

                                <option value="{{ $product->id }}">

                                    {{ $product->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Question --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Question
                            </label>

                            <input
                                type="text"
                                name="question"
                                class="form-control"
                                placeholder="Enter Question"
                                required>

                        </div>

                        {{-- Answer --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Answer
                            </label>

                            <textarea
                                name="answer"
                                rows="5"
                                class="form-control"
                                placeholder="Enter Answer"
                                required></textarea>

                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select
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

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Close

                    </button>

                    <button
                        class="ad-btn primary">

                        Save FAQ

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>