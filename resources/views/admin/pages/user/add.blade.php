<!-- Add User Modal -->
<div class="modal custom-modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="Form" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control" id="first_name" oninput="allowOnlyAlphabets(this)" maxlength="20" required>
                    </div>

                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control" id="last_name" oninput="allowOnlyAlphabets(this)" maxlength="20" required>
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" id="username" required>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <div style="position: relative;">
                            <input type="password" name="password" class="form-control" id="password" required>
                            <span id="togglePassword"
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; color: #aaa;">
                                <i class="fa-solid fa-eye-slash" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email">
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="added_by" class="form-label">Added By</label>
                        <input type="text" name="added_by" class="form-control" id="added_by"
                            value="{{ Auth::user()->username }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Timestamp</label>
                        <input type="text" class="form-control" value="{{ now()->format('d M Y \a\t h:i A') }}"
                            disabled>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="add-Btn" onclick="ValidationCheck();">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility - sign up
    document.getElementById('togglePassword')?.addEventListener('click', function() {
        const password = document.getElementById('password');
        this.firstElementChild.classList.toggle('fa-eye-slash');
        this.firstElementChild.classList.toggle('fa-eye');
        password.type = password.type === 'password' ? 'text' : 'password';
    });

    function ValidationCheck() {
        const first_name = document.getElementById("first_name");
        const last_name = document.getElementById("last_name");
        const username = document.getElementById("username");
        const password = document.getElementById("password");
        const email = document.getElementById("email");
        const status = document.getElementById("status");
        const form = document.getElementById("Form");
        const btn = document.getElementById("add-Btn");

        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        const usernameRegex = /^[a-zA-Z][a-zA-Z0-9_]{3,14}$/;
        const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&^_-])[A-Za-z\d@$!%*#?&^_-]{7,}$/;

        let isValid = true;

        // Reset all custom messages
        [first_name, last_name, status, email, username, password].forEach(field => field.setCustomValidity(""));

        if (first_name.value.trim() === "") {
            first_name.setCustomValidity("Please enter your first name.");
            isValid = false;
        } else if (last_name.value.trim() === "") {
            last_name.setCustomValidity("Please enter your last name.");
            isValid = false;
        } else if (username.value.trim() === "") {
            username.setCustomValidity("Please enter your Username.");
            isValid = false;
        } else if (!usernameRegex.test(username.value.trim())) {
            username.setCustomValidity(
                "Username must start with a letter and be 5–15 characters long. Use only letters, numbers, or underscore."
            );
            isValid = false;
        } else if (password.value.trim() === "") {
            password.setCustomValidity("Please enter a password.");
            isValid = false;
        } else if (!passwordRegex.test(password.value.trim())) {
            password.setCustomValidity(
                "Password must be at least 7 characters and include a letter, number, and special character.");
            isValid = false;
        } else if (email.value.trim() === "") {
            email.setCustomValidity("Please enter your email address.");
            isValid = false;
        } else if (!emailRegex.test(email.value.trim())) {
            email.setCustomValidity(
                "Please enter a valid Email address (e.g., example@gmail.com)."
            );
            isValid = false;
        } else if (status.value.trim() === "0") {
            status.setCustomValidity("Please select a Status.");
            isValid = false;
        }

        // Show messages if invalid
        if (!isValid) {
            form.reportValidity();
            return;
        } else {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Adding user...';
            add();
        }
    }

    function add() {
        submitFormData({
            formId: 'Form',
            btn: "add-Btn",
            btnText: "User",
            url: "{{ route('admin.user.user_add_api') }}",
            successMessage: 'Admin added successfully!',
        });
    }
</script>
