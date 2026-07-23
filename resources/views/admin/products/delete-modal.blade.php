<div class="modal fade" id="deleteProductModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    Delete Product

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal"></button>

            </div>

            <form
                id="deleteProductForm"
                method="POST">

                @csrf

                @method('DELETE')

                <div class="modal-body">

                    <h6>

                        Are you sure?

                    </h6>

                    <p>

                        You are going to delete

                        <strong id="deleteProductName"></strong>

                    </p>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        class="btn btn-danger">

                        Delete Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>