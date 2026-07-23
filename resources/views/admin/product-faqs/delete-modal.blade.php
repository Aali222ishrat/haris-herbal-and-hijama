<div class="modal fade" id="deleteFaqModal" tabindex="-1">

    <div class="modal-dialog">

        <form action="" id="deleteFaqForm" method="POST">
    @csrf
    @method('DELETE')

            @csrf
            @method('DELETE')

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Delete FAQ
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <p>

                        Are you sure you want to delete

                        <strong id="deleteFaqQuestion"></strong> ?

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

                        Delete

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>