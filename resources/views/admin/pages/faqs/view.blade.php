<!-- View FAQs Modal -->
<div class="modal custom-modal fade show" id="viewFaqsModal" style="display:block;" tabindex="-1"
    aria-labelledby="viewFaqsModalLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewFaqsModalLabel">View FAQ</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-12">
                    <label for="question" class="form-label">Question: <span class="text-danger">*</span></label>
                    <input type="text" name="question" class="form-control" id="question" disabled value="{{ $faqs->question }}"
                        placeholder="e.g., What services do you offer?" required>
                </div>

                <div class="col-md-12">
                    <label for="answer" class="form-label">Answer: <span class="text-danger">*</span></label>
                    <textarea name="answer" class="form-control" id="answer" disabled
                        placeholder="e.g., We provide 24/7 emergency care, specialist consultations, and advanced diagnostic services."
                        rows="4" required>{{ $faqs->answer }}</textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Status</label>
                    <select class="form-select" disabled>
                        <option value="1" {{ $faqs->status == '1' ? 'selected' : '' }}>Active</option>
                        <option value="2" {{ $faqs->status == '2' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Added By</label>
                    <input type="text" class="form-control" value="{{ $faqs->added_by }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Added On</label>
                    <input type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($faqs->created_at)->format('d-M-Y \a\t h:i:s A') }}"
                        disabled>
                </div>

                @if (!empty($faqs->updated_by))
                    <div class="col-md-6">
                        <label class="form-label">Updated By</label>
                        <input type="text" class="form-control" value="{{ $faqs->updated_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Updated On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($faqs->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
