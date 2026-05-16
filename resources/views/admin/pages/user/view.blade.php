<!-- Modal is shown as part of full page -->
<div class="modal custom-modal fade show" id="viewUserModal" style="display:block;" tabindex="-1"
    aria-labelledby="viewUserModalLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View User</h5>
                <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" value="{{ $user->first_name }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" value="{{ $user->last_name }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">passwords</label>
                    <input type="password" class="form-control" value="daniyal_10200" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" disabled>
                        <option value="1" {{ $user->status == '1' ? 'selected' : '' }}>Active</option>
                        <option value="2" {{ $user->status == '2' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Added By</label>
                    <input type="text" class="form-control" value="{{ $user->added_by }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Added On</label>
                    <input type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($user->created_at)->format('d-M-Y \a\t h:i:s A') }}" disabled>
                </div>

                @if (!empty($user->updated_by))
                    <div class="col-md-6">
                        <label class="form-label">Updated By</label>
                        <input type="text" class="form-control" value="{{ $user->updated_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Updated On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($user->updated_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
