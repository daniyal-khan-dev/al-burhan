<!-- Edit Testimonial Modal -->
<div class="modal custom-modal fade show" id="ViewTestimonialModal" style="display:block;" tabindex="-1"
    aria-labelledby="ViewTestimonialModalLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">View Testimonial</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name:</label>
                    <input type="text" class="form-control" value="{{ $testimonial->name }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Type:</label>
                    <input type="text" class="form-control" value="{{ $testimonial->type }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Feedback Message:</label>
                    <textarea class="form-control" rows="4" disabled >{{ $testimonial->feedback_message }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label><br>
                    @if ($testimonial->user_image)
                        <img src="{{ asset('assets/user/img/testimonial/' . $testimonial->user_image) }}" alt="Testimonial Image"
                            style="max-width: 120px; height: auto; border-radius: 5px;">
                    @else
                        <span>No Image</span>
                    @endif
                </div>

                <div class="col-md-12">
                    <label class="form-label">Status:</label>
                    <select class="form-select" disabled>
                        <option value="1" {{ $testimonial->status == '1' ? 'selected' : '' }}>Active</option>
                        <option value="2" {{ $testimonial->status == '2' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Added By</label>
                    <input type="text" class="form-control"
                        value="{{ $testimonial->added_by }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Added On</label>
                    <input type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($testimonial->created_at)->format('d-M-Y \a\t h:i:s A') }}" disabled>
                </div>

                @if (!empty($testimonial->updated_by))
                    <div class="col-md-6">
                        <label class="form-label">Updated By</label>
                        <input type="text" class="form-control" value="{{ $testimonial->updated_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Updated On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($testimonial->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
