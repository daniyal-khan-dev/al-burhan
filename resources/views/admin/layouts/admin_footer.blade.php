<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <h5 class="confirmAlertHeading mb-3"></h5>
                <p class="confirmAlertText mb-3"></p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" id="confirmModalOkBtn" class="btn btn-danger btn-sm">Yes</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sucess Modal -->
<div class="modal fade" id="statusSuccessModal" tabindex="-1" role="dialog" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body text-center p-lg-4">
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
                    <circle class="path circle" fill="none" stroke="#198754" stroke-width="6" stroke-miterlimit="10"
                        cx="65.1" cy="65.1" r="62.1" />
                    <polyline class="path check" fill="none" stroke="#198754" stroke-width="6" stroke-linecap="round"
                        stroke-miterlimit="10" points="100.2,40.2 51.5,88.8 29.8,67.5 " />
                </svg>
                <h4 class="successAlertHeading mt-3"></h4>
                <p class="successAlertText mt-3"></p>
                <button type="button" id="successModalOkBtn" class="btn btn-sm mt-3 btn-success"
                    data-bs-dismiss="modal">Ok</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="statusErrorsModal" tabindex="-1" role="dialog" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body text-center p-lg-4">
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
                    <circle class="path circle" fill="none" stroke="#db3646" stroke-width="6" stroke-miterlimit="10"
                        cx="65.1" cy="65.1" r="62.1" />
                    <line class="path line" fill="none" stroke="#db3646" stroke-width="6" stroke-linecap="round"
                        stroke-miterlimit="10" x1="34.4" y1="37.9" x2="95.8" y2="92.3" />
                    <line class="path line" fill="none" stroke="#db3646" stroke-width="6" stroke-linecap="round"
                        stroke-miterlimit="10" x1="95.8" y1="38" X2="34.4" y2="92.2" />
                </svg>
                <h4 class="errorAlertHeading mt-3"></h4>
                <p class="errorAlertText mt-3"></p>
                <button type="button" class="btn btn-sm mt-3 btn-danger" data-bs-dismiss="modal">Ok</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin page footer -->
<footer class="admin-footer">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            &copy; {{ date('Y') }} <strong>Al Burhan Healthcare</strong>. All rights reserved.
        </div>
        <div class="text-muted small">
            Admin Panel &middot; v1.0
        </div>
    </div>
</footer>

@if (session('error'))
    <div class="modal fade" id="sessionErrorsModal" style="background: #000000a3;" tabindex="-1" role="dialog"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-body text-center p-lg-4">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
                        <circle class="path circle" fill="none" stroke="#db3646" stroke-width="6"
                            stroke-miterlimit="10" cx="65.1" cy="65.1" r="62.1" />
                        <line class="path line" fill="none" stroke="#db3646" stroke-width="6"
                            stroke-linecap="round" stroke-miterlimit="10" x1="34.4" y1="37.9"
                            x2="95.8" y2="92.3" />
                        <line class="path line" fill="none" stroke="#db3646" stroke-width="6"
                            stroke-linecap="round" stroke-miterlimit="10" x1="95.8" y1="38"
                            X2="34.4" y2="92.2" />
                    </svg>
                    <h4 class="errorAlertHeading mt-3">Alert !</h4>
                    <p class="errorAlertText mt-3">{{ session('error') }}</p>
                    <button type="button" class="btn btn-sm mt-3 btn-danger" data-bs-dismiss="modal">Ok</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = new bootstrap.Modal(document.getElementById('sessionErrorsModal'));
            modal.show();
        });
    </script>
@endif

</div>

<!-- BOOTSTRAP - JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>

<!-- FONT AWESOME - JS CDN-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/fontawesome.min.js" integrity="sha512-j12pXc2gXZL/JZw5Mhi6LC7lkiXL0e2h+9ZWpqhniz0DkDrO01VNlBrG3LkPBn6DgG2b8CDjzJT+lxfocsS1Vw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="{{ asset('assets/admin/js/script.js') }}"></script>

<script>
    const toggleButton = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");

    toggleButton.addEventListener("click", function(e) {
        e.stopPropagation(); // prevent hiding immediately
        sidebar.classList.toggle("open");
    });

    document.addEventListener("click", function(e) {
        if (
            sidebar.classList.contains("open") &&
            !sidebar.contains(e.target) &&
            !toggleButton.contains(e.target)
        ) {
            sidebar.classList.remove("open");
        }
    });
</script>

</body>

</html>
