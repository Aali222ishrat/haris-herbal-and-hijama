<!-- Delete Sub Category Modal -->

<div class="modal fade" id="deleteSubCategoryModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">

                    <i class="fa-solid fa-trash-can me-2"></i>

                    Delete Sub Category

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>

            <form id="deleteSubCategoryForm" method="POST">

                @csrf
                @method('DELETE')

                <div class="modal-body text-center py-4">

                    <div class="mb-4">

                        <i class="fa-solid fa-circle-exclamation text-danger"
                           style="font-size:70px;"></i>

                    </div>

                    <h4 class="mb-3">

                        Are you sure?

                    </h4>

                    <p class="mb-1">

                        You are about to delete

                        <strong id="deleteSubCategoryName"></strong>

                    </p>

                    <p class="text-danger fw-semibold">

                        This action cannot be undone.

                    </p>

                </div>

                <div class="modal-footer justify-content-center">

                    <button type="button"
                            class="btn btn-secondary px-4"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="btn btn-danger px-4">

                        <i class="fa-solid fa-trash me-2"></i>

                        Delete

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>