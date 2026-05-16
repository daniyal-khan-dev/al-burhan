<!-- Add Testimonial Modal -->
<div class="modal custom-modal fade" id="addTestimonialModal" tabindex="-1" aria-labelledby="addTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="TestimonialForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Testimonial</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name: <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Example: Muhammad Ali" required>
                    </div>

                    <div class="col-md-6">
                        <label for="type" class="form-label">Type: <span class="text-danger">*</span></label>
                        <input type="text" name="type" class="form-control" placeholder="Example: Emergency Patient" id="type">
                    </div>

                    <div class="col-md-12">
                        <label for="feedback_message" class="form-label">Feedback Message <span class="text-danger">*</span></label>
                        <textarea name="feedback_message" class="form-control" placeholder="Example: I had a great experience at Alburhan Healthcare. The staff was friendly, the service was efficient, and the doctors were very professional. Highly recommend!" id="feedback_message" rows="4" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="user_image" class="form-label">Upload Image <span class="text-danger">*</span></label>
                        <input type="file" name="user_image" class="form-control" id="user_image" accept=".jpg,.jpeg,.png">
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="add-Btn" onclick="ValidationCheck('add');">Add Testimonial</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function ValidationCheck(actionType) {
        validateForm({
            formId: "TestimonialForm",
            btn: "add-Btn",
            btnText: "Testimonial",
            fields: [
                { id: "name", message: "Please enter Name."},
                { id: "type", message: "Please enter Type."},
                { id: "feedback_message", message: "Please enter Feedback Message."},
                { id: "user_image", message: "Please Select an image."},
                { id: "status", message: "Please select Status.", skipIf: "0"}
            ],
            onSuccess: () => { 
                add();
            }
        });
    }

    function add() {
        submitFormData({
            formId: 'TestimonialForm',
            btn: "add-Btn",
            btnText: "Testimonial",
            url: "{{ route('admin.testimonial.testimonial_add_api') }}",
            successMessage: 'Testimonial added successfully!',
        });
    }
</script>