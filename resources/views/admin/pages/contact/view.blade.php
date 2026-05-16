<div class="modal custom-modal fade show" id="viewContactModal" style="display:block;" tabindex="-1"
    aria-labelledby="viewContactModalLabel" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View Contact</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" value="{{ $contact->name }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" value="{{ $contact->email }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" value="{{ $contact->phone }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subject</label>
                    <input type="text" class="form-control" value="{{ $contact->subject }}" disabled>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" rows="4" disabled>{{ $contact->message }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>
