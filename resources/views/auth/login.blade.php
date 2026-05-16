<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <title>Admin Login - Al-Burhan Healthcare</title>
    
    <!-- FAVICONS -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/user/img/favicon/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/user/img/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/user/img/favicon/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/user/img/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/user/img/favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('assets/user/img/favicon/site.webmanifest') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/material-design-iconic-font@2.2.0/dist/css/material-design-iconic-font.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/user/css/auth.css') }}">

</head>

<body>
    <!-- Success Alert -->
    <div id="successAlert"
        class="fixed top-4 right-4 z-50 hidden w-full max-w-sm bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl shadow-lg"
        role="alert">
        <div class="flex items-start justify-between">
            <span id="successAlertText" class="text-sm font-medium"></span>
            <button type="button" onclick="hideSuccessAlert()" class="ml-4 text-green-700 hover:text-green-900">
                &times;
            </button>
        </div>
    </div>

    <!-- Error Alert -->
    <div id="errorAlert"
        class="fixed top-4 right-4 z-50 hidden w-full max-w-sm bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-lg"
        role="alert">
        <div class="flex items-start justify-between">
            <span id="errorAlertText" class="text-sm font-medium"></span>
            <button type="button" onclick="hideErrorAlert()" class="ml-4 text-red-700 hover:text-red-900">
                &times;
            </button>
        </div>
    </div>

    <div class="min-h-screen w-full grid lg:grid-cols-2">
        {{-- ============ Branded panel (left on desktop) ============ --}}
        <aside class="ab-login-brand hidden lg:flex lg:flex-col justify-between p-12 xl:p-16">
            <span class="ab-login-rings"></span>
            <span class="ab-login-ecg"></span>

            <div class="ab-login-content">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('assets/admin/img/logo/logo.png') }}" alt="Al Burhan" class="w-12 h-12 rounded-xl bg-white/10 p-1 ring-1 ring-white/15" />
                    <span class="text-white text-xl font-semibold tracking-wide">AL BURHAN <span class="opacity-70 font-normal">Healthcare</span></span>
                </a>
            </div>

            <div class="ab-login-content max-w-md">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-white/85 backdrop-blur">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#ff5a5f]"></span>
                    Admin Control Center
                </span>
                <h2 class="mt-5 text-4xl xl:text-5xl font-bold leading-tight">
                    Welcome back, <br>
                    <span class="bg-gradient-to-r from-[#ff5a5f] to-[#ff9aa0] bg-clip-text text-transparent">Doctor.</span>
                </h2>
                <p class="mt-4 text-white/70 leading-relaxed">
                    Sign in to manage appointments, doctors, services and content for the Al Burhan Healthcare platform &mdash; secure, fast, and always available.
                </p>

                <div class="mt-8 grid gap-3">
                    <div class="ab-feature">
                        <span class="ab-feature-ico"><i class="zmdi zmdi-shield-security"></i></span>
                        <div>
                            <div class="text-sm font-semibold">Encrypted &amp; secure</div>
                            <div class="text-xs text-white/60">Sessions protected with CSRF and HTTPS</div>
                        </div>
                    </div>
                    <div class="ab-feature">
                        <span class="ab-feature-ico"><i class="zmdi zmdi-favorite"></i></span>
                        <div>
                            <div class="text-sm font-semibold">Patient-first dashboard</div>
                            <div class="text-xs text-white/60">Everything you need in one place</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ab-login-content text-xs text-white/50">
                © {{ date('Y') }} Al Burhan Healthcare. All rights reserved.
            </div>
        </aside>

        {{-- ============ Form panel (right on desktop, full on mobile) ============ --}}
        <main class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md ab-fade-up">
                {{-- Mobile-only logo --}}
                <div class="lg:hidden flex items-center justify-center gap-3 mb-6">
                    <img src="{{ asset('assets/admin/img/logo/logo.png') }}" alt="Al Burhan" class="w-12 h-12" />
                    <h1 class="text-slate-900 text-2xl font-semibold">AL Burhan</h1>
                </div>

                <div class="ab-login-card p-7 sm:p-9">
                    <div class="text-center mb-7">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-[#d41d22] to-[#ff5a5f] text-white text-2xl shadow-lg shadow-red-200">
                            <i class="zmdi zmdi-lock"></i>
                        </span>
                        <h1 class="text-slate-900 text-2xl sm:text-3xl font-bold mt-4">Admin Sign In</h1>
                        <p class="text-slate-500 text-sm mt-2">Enter your credentials to access the dashboard</p>
                    </div>

                    <form id="Form" method="POST" class="space-y-5">

                        <div>
                            <label for="login_username" class="text-slate-700 text-sm font-medium mb-1.5 block">Username</label>
                            <div class="ab-input-wrap">
                                <i class="zmdi zmdi-account ab-input-icon"></i>
                                <input type="text" oninput="filterUsername(this); validateUsername()"
                                    id="login_username" name="login_username" maxlength="15" minlength="4"
                                    class="ab-input"
                                    placeholder="Enter your username" value="{{ old('login_username') }}" required />
                            </div>
                        </div>

                        <div>
                            <label for="login_password" class="text-slate-700 text-sm font-medium mb-1.5 block">Password</label>
                            <div class="ab-input-wrap">
                                <i class="zmdi zmdi-lock-outline ab-input-icon"></i>
                                <input id="login_password" name="login_password" type="password" required
                                    class="ab-input"
                                    placeholder="Enter your password" />
                                <span id="togglePassword" class="ab-input-toggle">
                                    <i class="zmdi zmdi-eye-off"></i>
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                            <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input id="remember" name="remember" type="checkbox" class="ab-check h-4 w-4 rounded border-slate-300" />
                                Remember me
                            </label>

                            <a href="javascript:void(0);" class="text-sm ab-link">Forgot password?</a>
                        </div>

                        <div class="pt-3">
                            <button type="button" onclick="ValidationCheck()" class="ab-btn-login">
                                <i class="zmdi zmdi-sign-in mr-1"></i>
                                Sign In to Dashboard
                            </button>
                        </div>

                        <p class="text-center text-xs text-slate-500 pt-2">
                            Protected admin area &middot; Unauthorized access is prohibited.
                        </p>
                    </form>
                </div>

                <p class="lg:hidden text-center text-xs text-slate-400 mt-6">
                    © {{ date('Y') }} Al Burhan Healthcare
                </p>
            </div>
        </main>
    </div>

    <script>
        function injectCSRFToken(formId) {
            // Remove any existing CSRF input
            const form = document.getElementById(formId);
            const existing = form.querySelector('input[name="_token"]');
            if (existing) existing.remove();
            
            // Create and append new CSRF token
            const csrfToken = '{{ csrf_token() }}';
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);
        }

        function filterUsername(input) {
            input.value = input.value.replace(/[^a-zA-Z0-9._]/g, '');
        }

        function validateUsername() {
            const username = document.getElementById("login_username");
            const usernameRegex = /^[a-zA-Z][a-zA-Z0-9_.]{4,15}$/;
            let isValid = true;

            username.setCustomValidity("");

            let value = username.value.trim();

            value = value.toLowerCase();
            username.value = value;

            if (value === "") {
                username.setCustomValidity("Please enter your Username.");
                isValid = false;
            } else if (!usernameRegex.test(value)) {
                username.setCustomValidity(
                    "Username must start with a letter and be 4–15 characters long. Use only letters, numbers, underscore or dot."
                );
                isValid = false;
            }

            if (!isValid) {
                username.reportValidity();
            }

            return isValid;
        }

        // Toggle password visibility - login
        document.getElementById('togglePassword')?.addEventListener('click', function() {
            const password = document.getElementById('login_password');
            this.firstElementChild.classList.toggle('zmdi-eye');
            this.firstElementChild.classList.toggle('zmdi-eye-off');
            password.type = password.type === 'password' ? 'text' : 'password';
        });

        function ValidationCheck() {
            const username = document.getElementById("login_username");
            const password = document.getElementById("login_password");
            const form = document.getElementById("Form");

            const usernameRegex = /^[a-zA-Z][a-zA-Z0-9_]{3,14}$/;
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&^_-])[A-Za-z\d@$!%*#?&^_-]{7,}$/;

            let isValid = true;

            // Reset all custom messages
            [username, password].forEach(field => field.setCustomValidity(""));

            if (username.value.trim() === "") {
                username.setCustomValidity("Please enter your Username.");
                isValid = false;
            } else if (!usernameRegex.test(username.value.trim())) {
                username.setCustomValidity(
                    "Username must start with a letter and be 4–15 characters long. Use only letters, numbers, or underscore."
                );
                isValid = false;
            } else if (password.value.trim() === "") {
                password.setCustomValidity("Please enter a password.");
                isValid = false;
            } else if (!passwordRegex.test(password.value.trim())) {
                password.setCustomValidity(
                    "Password must be at least 7 characters and include a letter, number, and special character.");
                isValid = false;
            }

            // Show messages if invalid
            if (!isValid) {
                form.reportValidity();
                return;
            } else {
                Login();
            }
        }

        function Login() {
            injectCSRFToken('Form');

            const formData = {
                login_username: document.getElementById("login_username").value.trim(),
                login_password: document.getElementById("login_password").value,
                remember: document.getElementById("remember").checked ? true : false
            };

            const token = document.querySelector('input[name="_token"]');

            if (!token || token.value === '') {
                showAlert('error', 'Something Went Wrong. Please refresh the page.');
                return;
            }

            $.ajax({
                url: "{{ route('login.submit') }}",
                type: "POST",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': token.value
                },
                success: function(response) {
                    showAlert('success', response.message || "Login successful!");
                    document.getElementById("Form").reset();

                    if (response.redirect) {
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let messages = '';
                        for (let field in errors) {
                            messages += `<div>${errors[field][0]}</div>`;
                        }
                        showAlert('error', messages);
                    } else {
                        showAlert('error', xhr.responseJSON?.message || "Something went wrong.");
                    }
                }
            });
        }

        function showAlert(type, message) {
            const alert = type === 'success' ? document.getElementById('successAlert') : document.getElementById(
                'errorAlert');
            const text = type === 'success' ? document.getElementById('successAlertText') : document.getElementById(
                'errorAlertText');

            text.innerHTML = message;
            alert.classList.add('show'); // Bootstrap fade-in
            alert.style.display = 'block';

            setTimeout(() => {
                if (type === 'success') hideSuccessAlert();
                else hideErrorAlert();
            }, 5000);
        }

        function hideSuccessAlert() {
            const alert = document.getElementById("successAlert");
            alert.classList.remove("show");
            setTimeout(() => alert.style.display = "none", 150); // Smooth hide
        }

        function hideErrorAlert() {
            const alert = document.getElementById("errorAlert");
            alert.classList.remove("show");
            setTimeout(() => alert.style.display = "none", 150); // Smooth hide
        }
    </script>

</body>

</html>
