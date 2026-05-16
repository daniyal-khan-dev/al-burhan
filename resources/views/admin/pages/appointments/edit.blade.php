<!-- Edit / Assign Appointment Modal -->
<div class="modal custom-modal fade" id="editAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="AppointmentUpdateForm" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $appointment->id }}">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Doctor & Schedule</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Patient</label>
                        <input type="text" class="form-control"
                            value="{{ $appointment->first_name }} {{ $appointment->last_name }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email (notification will be sent)</label>
                        <input type="text" class="form-control" value="{{ $appointment->email }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Requested Doctor</label>
                        <input type="text" class="form-control" value="{{ $appointment->requested_doctor ?? '—' }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Requested Slot</label>
                        <input type="text" class="form-control" value="{{ $appointment->requested_slot ?? '—' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label for="assigned_doctor_id" class="form-label">Assign Doctor <span class="text-danger">*</span></label>
                        <select name="assigned_doctor_id" id="assigned_doctor_id" class="form-select" required>
                            <option value="">— Select Doctor —</option>
                            @foreach ($doctors as $d)
                                <option value="{{ $d->id }}"
                                    {{ $appointment->assigned_doctor_id == $d->id ? 'selected' : '' }}>
                                    {{ $d->name }} — {{ $d->specialization }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="scheduled_at" class="form-label">Date &amp; Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control"
                            value="{{ $appointment->scheduled_at ? $appointment->scheduled_at->format('Y-m-d\TH:i') : '' }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label for="appt_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="appt_status" id="appt_status" class="form-select">
                            <option value="pending"   {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label for="admin_notes" class="form-label">Admin Notes</label>
                        <textarea name="admin_notes" id="admin_notes" class="form-control" rows="3"
                            placeholder="Optional internal notes for this appointment...">{{ $appointment->admin_notes }}</textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="update-Btn"
                        onclick="AppointmentUpdateValidationCheck();">Save &amp; Notify Patient</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function AppointmentUpdateValidationCheck() {
        validateForm({
            formId: "AppointmentUpdateForm",
            btn: "update-Btn",
            btnText: "Appointment",
            fields: [
                { id: "assigned_doctor_id", message: "Please assign a Doctor." },
                { id: "scheduled_at", message: "Please select Date & Time." },
                { id: "appt_status", message: "Please select Status." }
            ],
            onSuccess: () => {
                AppointmentUpdate();
            }
        });
    }

    function AppointmentUpdate() {
        submitFormData({
            formId: 'AppointmentUpdateForm',
            btn: "update-Btn",
            btnText: "Appointment",
            url: "{{ route('admin.appointment.appointment_update_api') }}",
            successMessage: 'Appointment updated. Email notification sent to patient.',
        });
    }
</script>
