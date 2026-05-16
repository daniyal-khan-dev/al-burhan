<!-- Edit Service Modal -->
<div class="modal custom-modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="ServiceUpdateForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="service_id" value="{{ $service->id }}">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Service</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="service_name" class="form-label">Service Name: <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="{{ $service->service_name }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label for="service_icon" class="form-label">Service Icon: <span
                                class="text-danger">*</span></label>
                        <input type="text" name="serviceicon" class="form-control" id="service_icon"
                            value="{{ $service->service_icon }}" required>
                    </div>

                    <div class="col-md-12">
                        <label for="service_description" class="form-label">Service Description: <span
                                class="text-danger">*</span></label>
                        <textarea name="servicedescription" class="form-control" id="service_description" rows="4" required>{{ $service->service_description }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="ser_status" id="status" class="form-select">
                            <option value="1" {{ $service->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $service->status == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added By</label>
                        <input type="text" class="form-control" value="{{ $service->added_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($service->created_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
                    </div>

                    @if (!empty($service->updated_by))
                        <div class="col-md-6">
                            <label class="form-label">Updated By</label>
                            <input type="text" class="form-control" value="{{ $service->updated_by }}" disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Updated On</label>
                            <input type="text" class="form-control"
                                value="{{ \Carbon\Carbon::parse($service->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                                disabled>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="update-Btn"
                        onclick="ValidationCheck('update');">Update Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function ValidationCheck(actionType) {
        validateForm({
            formId: "ServiceUpdateForm",
            btn: "update-Btn",
            btnText: "Service",
            fields: [{
                    id: "serviceicon",
                    message: "Please enter Service Icon."
                },
                {
                    id: "servicedescription",
                    message: "Please enter Service Description."
                },
                {
                    id: "ser_status",
                    message: "Please select Status."
                }
            ],
            onSuccess: () => {
                if (actionType === 'update') Update();
            }
        });
    }

    function Update() {
        submitFormData({
            formId: 'ServiceUpdateForm',
            btn: "update-Btn",
            btnText: "Service",
            url: "{{ route('admin.service.service_update_api') }}",
            successMessage: 'Service updated successfully!',
        });
    }
</script>
