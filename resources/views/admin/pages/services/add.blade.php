<!-- Add Service Modal -->
<div class="modal custom-modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="ServiceForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Service</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="service_name" class="form-label">Service Name: <span class="text-danger">*</span></label>
                        <input type="text" name="service_name" class="form-control" id="service_name" placeholder="Example: Emergency Care" required>
                    </div>

                    <div class="col-md-6">
                        <label for="service_icon" class="form-label">Service Icon: <span class="text-danger">*</span></label>
                        <input type="text" name="service_icon" class="form-control" id="service_icon" placeholder="Example: fas fa-ambulance" required>
                    </div>

                    <div class="col-md-12">
                        <label for="service_description" class="form-label">Service Description: <span class="text-danger">*</span></label>
                        <textarea name="service_description" class="form-control" id="service_description" placeholder="Example: Al-Burhan Health Care provides 24/7 emergency care with rapid triage, immediate attention, and life-saving treatment for critical conditions, managed by experienced emergency professionals." rows="4" required></textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="added_by" class="form-label">Added By</label>
                        <input type="text" name="added_by" class="form-control" id="added_by"
                            value="{{ Auth::user()->username }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Timestamp</label>
                        <input type="text" class="form-control" value="{{ now()->format('d M Y \a\t h:i A') }}"
                            disabled>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="add-Btn" onclick="ValidationCheck('add');">Add Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    function ValidationCheck(actionType) {
        validateForm({
            formId: "ServiceForm",
            btn: "add-Btn",
            btnText: "Service",
            fields: [
                { id: "service_name", message: "Please enter Sevice Name."},
                { id: "service_icon", message: "Please enter Sevice Icon."},
                { id: "service_description", message: "Please enter Service Description."},
                { id: "status", message: "Please select Status."}
            ],
            onSuccess: () => {
                add()
            }
        });
    }

    function add() {
        submitFormData({
            formId: 'ServiceForm',
            btn: "update-Btn",
            btnText: "Service",
            url: "{{ route('admin.service.service_add_api') }}",
            successMessage: 'Service added successfully!',
        });
    }
</script>
