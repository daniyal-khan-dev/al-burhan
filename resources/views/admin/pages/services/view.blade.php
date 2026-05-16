<!-- View Service Modal -->
<div class="modal custom-modal fade show" id="viewServiceModal" style="display:block;" tabindex="-1"
    aria-labelledby="viewServiceModalLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewServiceModalLabel">View Service</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Service Name:</label>
                    <input type="text" class="form-control" value="{{ $service->service_name }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Service Icon:</label>
                    <input type="text" class="form-control" value="{{ $service->service_icon }}" disabled>


                </div>

                <div class="col-md-12">
                    <label class="form-label">Service Description</label>
                    <textarea class="form-control" rows="4" disabled>{{ $service->service_description }}</textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Status</label>
                    <select class="form-select" disabled>
                        <option value="1" {{ $service->status == '1' ? 'selected' : '' }}>Active</option>
                        <option value="2" {{ $service->status == '2' ? 'selected' : '' }}>Inactive</option>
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
        </div>
    </div>
</div>
