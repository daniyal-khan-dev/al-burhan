<!-- Add Doctor Modal -->
<div class="modal custom-modal fade" id="addDoctorModal" tabindex="-1" aria-labelledby="addDoctorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="DoctorForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="schedule" id="scheduleInput">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Doctor</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Doctor Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" id="name"
                            placeholder="Dr. Ayesha Khan" required>
                    </div>

                    <div class="col-md-6">
                        <label for="specialization" class="form-label">Specialization <span class="text-danger">*</span></label>
                        <input type="text" name="specialization" class="form-control" id="specialization"
                            placeholder="Consultant Gynecologist" required>
                    </div>

                    <div class="col-md-6">
                        <label for="rating" class="form-label">Rating (0–5) <span class="text-danger">*</span></label>
                        <input type="number" name="rating" class="form-control" id="rating"
                            placeholder="4.8" step="0.1" min="0" max="5" required>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label for="image" class="form-label">Doctor Photo (jpg/png, max 4MB) <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" id="image"
                            accept="image/png, image/jpeg, image/jpg" required>
                    </div>

                    <!-- Schedule Builder -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Weekly Schedule <small class="text-muted fw-normal">(optional — select days and add time slots)</small></label>
                        <div id="addScheduleBuilder">
                            @php
                                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                            @endphp
                            @foreach($days as $day)
                            @php $slug = strtolower($day); @endphp
                            <div class="schedule-day-row mb-2" data-day="{{ $slug }}">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input day-toggle" type="checkbox"
                                            id="add_day_{{ $slug }}" data-day="{{ $slug }}" data-builder="addScheduleBuilder">
                                        <label class="form-check-label fw-medium" for="add_day_{{ $slug }}">{{ $day }}</label>
                                    </div>
                                </div>
                                <div class="day-slots ps-4 d-none" id="add_slots_{{ $slug }}">
                                    <div class="slots-container"></div>
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-1 add-slot-btn"
                                        data-day="{{ $slug }}" data-builder="addScheduleBuilder">
                                        <i class="fas fa-plus"></i> Add Time Slot
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added By</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->username }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Timestamp</label>
                        <input type="text" class="form-control"
                            value="{{ now()->format('d M Y \a\t h:i A') }}" disabled>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="add-Btn"
                        onclick="DoctorValidationCheck('add');">Add Doctor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function DoctorValidationCheck(actionType) {
        buildScheduleJson('addScheduleBuilder', 'scheduleInput');
        validateForm({
            formId: "DoctorForm",
            btn: "add-Btn",
            btnText: "Doctor",
            fields: [
                { id: "name", message: "Please enter Doctor Name." },
                { id: "specialization", message: "Please enter Specialization." },
                { id: "rating", message: "Please enter Rating (0–5)." },
                { id: "image", message: "Please upload a Doctor Photo." },
                { id: "status", message: "Please select Status." }
            ],
            onSuccess: () => {
                if (actionType === 'add') DoctorAdd();
            }
        });
    }

    function DoctorAdd() {
        submitFormData({
            formId: 'DoctorForm',
            btn: "add-Btn",
            btnText: "Doctor",
            url: "{{ route('admin.doctor.doctor_add_api') }}",
            successMessage: 'Doctor added successfully!',
        });
    }
</script>
