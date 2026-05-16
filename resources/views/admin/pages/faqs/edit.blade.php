<!-- Edit FAQ Modal -->
<div class="modal custom-modal fade" id="editFaqsModal" tabindex="-1" aria-labelledby="editFaqsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="FaqUpdateForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                    <input type="hidden" name="data_id" id="data_id" value="{{ $faqs->id }}">
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-12">
                        <label for="faq_question" class="form-label">Question: <span
                                class="text-danger">*</span></label>
                        <input type="text" name="faq_question" class="form-control" id="faq_question"
                            value="{{ $faqs->question }}" placeholder="e.g., What services do you offer?" required>
                    </div>

                    <div class="col-md-12">
                        <label for="faq_answer" class="form-label">Answer: <span class="text-danger">*</span></label>
                        <textarea name="faq_answer" class="form-control" id="faq_answer"
                            placeholder="e.g., We provide 24/7 emergency care, specialist consultations, and advanced diagnostic services."
                            rows="4" required>{{ $faqs->answer }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="faq_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="faq_status" id="faq_status" class="form-select">
                            <option value="1" {{ $faqs->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $faqs->status == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                <div class="col-md-6">
                    <label class="form-label">Added By</label>
                    <input type="text" class="form-control" value="{{ $faqs->added_by }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Added On</label>
                    <input type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($faqs->created_at)->format('d-M-Y \a\t h:i:s A') }}"
                        disabled>
                </div>

                @if (!empty($faqs->updated_by))
                    <div class="col-md-6">
                        <label class="form-label">Updated By</label>
                        <input type="text" class="form-control" value="{{ $faqs->updated_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Updated On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($faqs->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
                    </div>
                @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="update-Btn" onclick="ValidationCheck('update');">Update
                        FAQ</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    function ValidationCheck(actionType) {
        validateForm({
            formId: "FaqUpdateForm",
            btn: "update-Btn",
            btnText: "FAQ",
            fields: [{
                    id: "faq_question",
                    message: "Please enter Question."
                },
                {
                    id: "faq_answer",
                    message: "Please enter Answer."
                },
                {
                    id: "faq_status",
                    message: "Please select Status.",
                    skipIf: "2"
                }
            ],
            onSuccess: () => {
                if (actionType === 'add') add();
                else if (actionType === 'update') update();
                console.log('Validation successful');
            }
        });
    }

    function update() {
        submitFormData({
            formId: 'FaqUpdateForm',
            btn: "update-Btn",
            btnText: "FAQ",
            url: "{{ route('admin.faqs.faqs_update_api') }}",
            successMessage: 'FAQ Updated successfully!',
        });
    }
</script>
