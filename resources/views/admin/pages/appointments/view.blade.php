<!-- View Appointment Modal -->
<div class="modal custom-modal fade" id="viewAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Appointment Details</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Patient Name</label>
                    <input type="text" class="form-control"
                        value="{{ $appointment->first_name }} {{ $appointment->last_name }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Phone</label>
                    <input type="text" class="form-control" value="{{ $appointment->phone_no }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Email</label>
                    <input type="text" class="form-control" value="{{ $appointment->email }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Status</label>
                    <input type="text" class="form-control" value="{{ ucfirst($appointment->status) }}" disabled>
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
                    <label class="form-label fw-bold">Assigned Doctor</label>
                    <input type="text" class="form-control"
                        value="{{ optional($appointment->assignedDoctor)->name ?? 'Not assigned yet' }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Scheduled At</label>
                    <input type="text" class="form-control"
                        value="{{ $appointment->scheduled_at ? $appointment->scheduled_at->format('d M Y, h:i A') : 'Not scheduled' }}"
                        disabled>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-bold">Patient Message</label>
                    <textarea class="form-control" rows="3" disabled>{{ $appointment->message ?? '' }}</textarea>
                </div>
                @if (!empty($appointment->admin_notes))
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Admin Notes</label>
                        <textarea class="form-control" rows="2" disabled>{{ $appointment->admin_notes }}</textarea>
                    </div>
                @endif
                <div class="col-md-6">
                    <label class="form-label fw-bold">Requested On</label>
                    <input type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($appointment->created_at)->format('d-M-Y \a\t h:i:s A') }}" disabled>
                </div>
                @if (!empty($appointment->updated_by))
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Updated By</label>
                        <input type="text" class="form-control" value="{{ $appointment->updated_by }}" disabled>
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
