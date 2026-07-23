<!-- ==========================================
WRITE REVIEW MODAL
========================================== -->

<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-header">

                <h4 class="modal-title">

                    Write Your Review

                </h4>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body p-4">

                <form action="{{ route('reviews.store', $product->id) }}" method="POST">

                    @csrf

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Full Name <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}"
            placeholder="Enter your full name"
            required>

        @error('name')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Email
        </label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}"
            placeholder="Enter your email">

        @error('email')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>

                    <div class="mb-3">

                        <label class="form-label">

                            Rating

                        </label>

                        <select name="rating" class="form-select" required>

                            <option value="">

                                Select Rating

                            </option>

                            <option value="5">

                                ★★★★★ (5 Stars)

                            </option>

                            <option value="4">

                                ★★★★☆ (4 Stars)

                            </option>

                            <option value="3">

                                ★★★☆☆ (3 Stars)

                            </option>

                            <option value="2">

                                ★★☆☆☆ (2 Stars)

                            </option>

                            <option value="1">

                                ★☆☆☆☆ (1 Star)

                            </option>

                        </select>

                        @error('rating')

                        <div class="text-danger mt-1">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Review

                        </label>

                        <textarea name="review" rows="6" class="form-control" placeholder="Write your honest review..."
                            required>{{ old('review') }}</textarea>

                        @error('review')

                        <div class="text-danger mt-1">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <button type="submit" class="btn btn-success px-5">

                        Submit Review

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>