<!-- Add Faqs Modal -->
<div class="modal custom-modal fade" id="addFaqModal" tabindex="-1" aria-labelledby="addFaqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="FaqForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Faq</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-12">
                        <label for="question" class="form-label">Question: <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control" id="question"
                            placeholder="e.g., What services do you offer?" required>
                    </div>

                    <div class="col-md-12">
                        <label for="answer" class="form-label">Answer: <span class="text-danger">*</span></label>
                        <textarea name="answer" class="form-control" id="answer"
                            placeholder="e.g., We provide 24/7 emergency care, specialist consultations, and advanced diagnostic services."
                            rows="4" required></textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="add-Btn" onclick="ValidationCheck('add');">Add
                        FAQ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function ValidationCheck(actionType) {
        validateForm({
            formId: "FaqForm",
            btn: "add-Btn",
            btnText: "FAQ",
            fields: [{
                    id: "question",
                    message: "Please enter Question."
                },
                {
                    id: "answer",
                    message: "Please enter Answer."
                },
                {
                    id: "status",
                    message: "Please select Status.",
                    skipIf: "2"
                }
            ],
            onSuccess: () => {
                if (actionType === 'add') add();
                else if (actionType === 'update') update();
            }
        });
    }

    function add() {
        submitFormData({
            formId: 'FaqForm',
            btn: "add-Btn",
            btnText: "FAQ",
            url: "{{ route('admin.faqs.faqs_add_api') }}",
            successMessage: 'FAQ added successfully!',
        });
    }
</script>
