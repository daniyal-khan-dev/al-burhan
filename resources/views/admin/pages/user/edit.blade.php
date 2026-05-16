<!-- Edit User Modal -->
<div class="modal custom-modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="UserUpdateForm" method="POST">
                @csrf
                <input type="hidden" name="id" id="edit_user_id" value="{{ $user->id }}">

                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="edit_first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control" id="edit_first_name" oninput="allowOnlyAlphabets(this)" required maxlength="20" value="{{ $user->first_name }}">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control" id="edit_last_name" oninput="allowOnlyAlphabets(this)" required maxlength="20" value="{{ $user->last_name }}">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_user_name" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="user_name" class="form-control" id="edit_user_name" value="{{ $user->username }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_password" class="form-label">Password</label>
                        <div style="position: relative;">
                            <input type="password" name="password" class="form-control" id="edit_password" placeholder="Leave blank to keep old password">
                            <span id="togglePasswordEdit" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; color: #aaa;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="edit_email" value="{{ $user->email }}">
                    </div>

                    <div class="col-md-6">
                        <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="2" {{ $user->status == 2 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added By</label>
                        <input type="text" class="form-control" value="{{ $user->added_by }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Added On</label>
                        <input type="text" class="form-control"
                            value="{{ \Carbon\Carbon::parse($user->created_at)->format('d-M-Y \a\t h:i:s A') }}"
                            disabled>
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

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="update-Btn" onclick="ValidationCheck('update')">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    // Toggle password visibility
    document.getElementById('togglePasswordEdit')?.addEventListener('click', function() {
        const password = document.getElementById('edit_password');
        this.firstElementChild.classList.toggle('fa-eye-slash');
        this.firstElementChild.classList.toggle('fa-eye');
        password.type = password.type === 'password' ? 'text' : 'password';
    });

    function ValidationCheck(actionType) {
        validateForm({
            formId: "UserUpdateForm",
            btn: "update-Btn",
            btnText: "User",
            fields: [
                { id: "edit_first_name", message: "Please enter first name.", maxLength: 20 },
                { id: "edit_last_name", message: "Please enter last name.",  maxLength: 20 },
                { id: "edit_user_name", message: "Please enter Username." },
                { id: "edit_status", message: "Please select Status.", skipIf: "0" }
            ],
            onSuccess: () => {
                Update();
            }
        });
    }

    function Update() {
        submitFormData({
            formId: 'UserUpdateForm',
            btn: "update-Btn",
            btnText: "User",
            url: "{{ route('admin.user.user_update_api') }}",
            successMessage: 'User updated successfully!',
        });
    }
</script>
