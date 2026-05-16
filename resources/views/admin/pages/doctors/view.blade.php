<!-- View Doctor Modal -->
<div class="modal custom-modal fade" id="viewDoctorModal" tabindex="-1" aria-labelledby="viewDoctorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Doctor Details</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-12 text-center">
                    @if ($doctor->image)
                        <img src="{{ asset('assets/user/img/doctors/' . $doctor->image) }}" alt="{{ $doctor->name }}"
                            style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:4px solid #d41d22;">
                    @else
                        <div class="d-inline-flex align-items-center justify-content-center"
                            style="width:120px;height:120px;border-radius:50%;background:#f1f5f9;color:#94a3b8;font-size:2rem;">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" class="form-control" value="{{ $doctor->name }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Specialization</label>
                    <input type="text" class="form-control" value="{{ $doctor->specialization }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Rating</label>
                    <input type="text" class="form-control" value="{{ $doctor->rating }} / 5" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Status</label>
                    <input type="text" class="form-control"
                        value="{{ $doctor->status === '1' ? 'Active' : 'Inactive' }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Added By</label>
                    <input type="text" class="form-control" value="{{ $doctor->added_by }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Added On</label>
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

                @php
                    $schedule = is_array($doctor->schedule) ? $doctor->schedule : (json_decode($doctor->schedule ?? '{}', true) ?? []);
                    $dayLabels = ['monday'=>'Monday','tuesday'=>'Tuesday','wednesday'=>'Wednesday','thursday'=>'Thursday','friday'=>'Friday','saturday'=>'Saturday','sunday'=>'Sunday'];
                @endphp
                @if(!empty($schedule))
                <div class="col-md-12">
                    <label class="form-label fw-bold">Weekly Schedule</label>
                    <div class="border rounded p-3" style="background:#f8fafc;">
                        <div class="row g-2">
                        @foreach($dayLabels as $slug => $label)
                            @if(!empty($schedule[$slug]))
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-2">
                                    <span class="badge bg-primary text-white mt-1" style="min-width:80px;text-align:center;">{{ $label }}</span>
                                    <div>
                                        @foreach($schedule[$slug] as $slot)
                                            @php $parts = explode('-', $slot, 2); @endphp
                                            <span class="badge bg-light text-dark border me-1 mb-1" style="font-size:0.8rem;">
                                                <i class="fas fa-clock me-1 text-muted" style="font-size:0.7rem;"></i>
                                                {{ isset($parts[0]) ? \Carbon\Carbon::createFromFormat('H:i', $parts[0])->format('h:i A') : '' }}
                                                –
                                                {{ isset($parts[1]) ? \Carbon\Carbon::createFromFormat('H:i', $parts[1])->format('h:i A') : '' }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                        </div>
                    </div>
                </div>
                @else
                <div class="col-md-12">
                    <label class="form-label fw-bold">Weekly Schedule</label>
                    <p class="text-muted mb-0"><em>No schedule set.</em></p>
                </div>
                @endif
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
