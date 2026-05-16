<!-- Edit Doctor Modal -->
<div class="modal custom-modal fade" id="editDoctorModal" tabindex="-1" aria-labelledby="editDoctorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="DoctorUpdateForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $doctor->id }}">
                <input type="hidden" name="schedule" id="editScheduleInput">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Doctor</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="doc_name" class="form-label">Doctor Name <span class="text-danger">*</span></label>
                        <input type="text" name="doc_name" class="form-control" id="doc_name"
                            value="{{ $doctor->name }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="doc_specialization" class="form-label">Specialization <span class="text-danger">*</span></label>
                        <input type="text" name="doc_specialization" class="form-control" id="doc_specialization"
                            value="{{ $doctor->specialization }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="doc_rating" class="form-label">Rating (0–5) <span class="text-danger">*</span></label>
                        <input type="number" name="doc_rating" class="form-control" id="doc_rating"
                            value="{{ $doctor->rating }}" step="0.1" min="0" max="5" required>
                    </div>

                    <div class="col-md-6">
                        <label for="doc_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="doc_status" id="doc_status" class="form-select">
                            <option value="1" {{ $doctor->status === '1' ? 'selected' : '' }}>Active</option>
                            <option value="2" {{ $doctor->status === '2' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label for="doc_image" class="form-label">Replace Photo (optional)</label>
                        <input type="file" name="doc_image" class="form-control" id="doc_image"
                            accept="image/png, image/jpeg, image/jpg">
                        @if ($doctor->image)
                            <small class="text-muted d-block mt-1">Current: {{ $doctor->image }}</small>
                        @endif
                    </div>

                    <!-- Schedule Builder -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Weekly Schedule <small class="text-muted fw-normal">(select days and add time slots)</small></label>
                        <div id="editScheduleBuilder">
                            @php
                                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                                $existingSchedule = is_array($doctor->schedule) ? $doctor->schedule : (json_decode($doctor->schedule ?? '{}', true) ?? []);
                            @endphp
                            @foreach($days as $day)
                            @php
                                $slug = strtolower($day);
                                $daySlots = $existingSchedule[$slug] ?? [];
                                $isActive = !empty($daySlots);
                            @endphp
                            <div class="schedule-day-row mb-2" data-day="{{ $slug }}">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input day-toggle" type="checkbox"
                                            id="edit_day_{{ $slug }}"
                                            data-day="{{ $slug }}"
                                            data-builder="editScheduleBuilder"
                                            {{ $isActive ? 'checked' : '' }}>
                                        <label class="form-check-label fw-medium" for="edit_day_{{ $slug }}">{{ $day }}</label>
                                    </div>
                                </div>
                                <div class="day-slots ps-4 {{ $isActive ? '' : 'd-none' }}" id="edit_slots_{{ $slug }}">
                                    <div class="slots-container">
                                        @foreach($daySlots as $slot)
                                        @php $parts = explode('-', $slot, 2); @endphp
                                        <div class="slot-row d-flex align-items-center gap-2 mb-2">
                                            <input type="time" class="form-control form-control-sm slot-from" value="{{ $parts[0] ?? '' }}" style="max-width:130px">
                                            <span class="text-muted small">to</span>
                                            <input type="time" class="form-control form-control-sm slot-to" value="{{ $parts[1] ?? '' }}" style="max-width:130px">
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-slot-btn"><i class="fas fa-times"></i></button>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-1 add-slot-btn"
                                        data-day="{{ $slug }}" data-builder="editScheduleBuilder">
                                        <i class="fas fa-plus"></i> Add Time Slot
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added By</label>
                        <input type="text" class="form-control" value="{{ $doctor->added_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($doctor->created_at)->format('d-M-Y \a\t h:i:s A') }}" disabled>
                    </div>

                    @if (!empty($doctor->updated_by))
                        <div class="col-md-6">
                            <label class="form-label">Updated By</label>
                            <input type="text" class="form-control" value="{{ $doctor->updated_by }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Updated On</label>
                            <input type="text" class="form-control"
                                value="{{ \Carbon\Carbon::parse($doctor->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                                disabled>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="update-Btn"
                        onclick="DoctorEditValidationCheck();">Update Doctor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function DoctorEditValidationCheck() {
        buildScheduleJson('editScheduleBuilder', 'editScheduleInput');
        validateForm({
            formId: "DoctorUpdateForm",
            btn: "update-Btn",
            btnText: "Doctor",
            fields: [
                { id: "doc_name", message: "Please enter Doctor Name." },
                { id: "doc_specialization", message: "Please enter Specialization." },
                { id: "doc_rating", message: "Please enter Rating (0–5)." },
                { id: "doc_status", message: "Please select Status." }
            ],
            onSuccess: () => {
                DoctorUpdate();
            }
        });
    }

    function DoctorUpdate() {
        submitFormData({
            formId: 'DoctorUpdateForm',
            btn: "update-Btn",
            btnText: "Doctor",
            url: "{{ route('admin.doctor.doctor_update_api') }}",
            successMessage: 'Doctor updated successfully!',
        });
    }
</script>
