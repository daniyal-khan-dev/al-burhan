<!-- Edit Testimonial Modal -->
<div class="modal custom-modal fade" id="editTestimonialModal" tabindex="-1" aria-labelledby="editTestimonialModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="EditTestimonialForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="data_id" id="testimonial_id" value="{{ $testimonial->id }}">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Testimonial</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name: <span class="text-danger">*</span></label>
                        <input type="text" name="test_name" class="form-control" id="edit_name"
                            value="{{ $testimonial->name }}" placeholder="Example: Muhammad Ali" required>
                    </div>

                    <div class="col-md-6">
                        <label for="type" class="form-label">Type: <span class="text-danger">*</span></label>
                        <input type="text" name="test_type" class="form-control" id="edit_type"
                            value="{{ $testimonial->type }}" placeholder="Example: Emergency Patient" required>
                    </div>

                    <div class="col-md-12">
                        <label for="feedback_message" class="form-label">Feedback Message <span
                                class="text-danger">*</span></label>
                        <textarea name="feedbackmessage" class="form-control" id="edit_feedback_message" rows="4" required>{{ $testimonial->feedback_message }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Current Image</label><br>
                        @if ($testimonial->user_image)
                            <img src="{{ asset('assets/user/img/testimonial/' . $testimonial->user_image) }}"
                                alt="Testimonial Image" style="max-width: 120px; border-radius: 5px;">
                        @else
                            <span>No Image</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="user_image" class="form-label">Upload New Image</label>
                        <input type="file" name="userimage" class="form-control" id="edit_user_image"
                            accept=".jpg,.jpeg,.png">
                    </div>

                    <div class="col-md-12">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="test_status" id="edit_status" class="form-select">
                            <option value="1" {{ $testimonial->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="2" {{ $testimonial->status == '2' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added By</label>
                        <input type="text" class="form-control" value="{{ $testimonial->added_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($testimonial->created_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
                    </div>

                    @if (!empty($testimonial->updated_by))
                        <div class="col-md-6">
                            <label class="form-label">Updated By</label>
                            <input type="text" class="form-control" value="{{ $testimonial->updated_by }}" disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Updated On</label>
                            <input type="text" class="form-control"
                                value="{{ \Carbon\Carbon::parse($testimonial->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                                disabled>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="update-Btn"
                        onclick="ValidationCheck('update');">Update Testimonial</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function ValidationCheck(actionType) {
        validateForm({
            formId: 'EditTestimonialForm',
            btn: "update-Btn",
            btnText: "Testimonial",
            fields: [{
                    id: "test_name",
                    message: "Please enter Name."
                },
                {
                    id: "test_type",
                    message: "Please enter Type."
                },
                {
                    id: "feedbackmessage",
                    message: "Please enter Feedback Message."
                },
                {
                    id: "test_status",
                    message: "Please select Status.",
                    skipIf: "0"
                }
            ],
            onSuccess: () => {
                update()
            }
        });
    }

    function update() {
        submitFormData({
            formId: 'EditTestimonialForm',
            btn: "update-Btn",
            btnText: "Testimonial",
            url: "{{ route('admin.testimonial.testimonial_update_api') }}",
            successMessage: 'Testimonial updated successfully!',
        });
    }
</script>
