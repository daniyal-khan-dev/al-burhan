document.addEventListener('contextmenu', function (e) {
    e.preventDefault();
});

// Block common inspect shortcuts
document.addEventListener('keydown', function (e) {
    if (
        e.key === "F12" ||
        (e.ctrlKey && e.shiftKey && e.key === "I") ||
        (e.ctrlKey && e.shiftKey && e.key === "J") ||
        (e.ctrlKey && e.key === "U")
    ) {
        e.preventDefault();
    }
});

$(function () {
    const $contextMenu = $("#contextMenu");
    let selectedId = null;

    $(document).on(
        "contextmenu",
        ".table-responsive table tbody tr",
        function (e) {
            if ($(this).attr("id") === "no-record-found") {
                return; // do nothing
            }

            e.preventDefault();
            selectedId = $(this).data("id");

            // Show off-screen first to measure its real size
            $contextMenu.css({
                position: "fixed",
                display: "block",
                left: "-9999px",
                top: "-9999px",
                zIndex: 10000,
            });

            const menuW = $contextMenu.outerWidth() || 180;
            const menuH = $contextMenu.outerHeight() || 160;
            const winW = $(window).width();
            const winH = $(window).height();
            const margin = 8;

            // e.clientX/Y are viewport-relative — what position:fixed wants
            let x = e.clientX;
            let y = e.clientY;

            // Flip horizontally if menu would overflow the right edge
            if (x + menuW + margin > winW) {
                x = Math.max(margin, x - menuW);
            }
            // Flip vertically if menu would overflow the bottom edge
            if (y + menuH + margin > winH) {
                y = Math.max(margin, y - menuH);
            }

            $contextMenu.css({
                left: x + "px",
                top: y + "px",
            });

            return false;
        }
    );

    $(document).on("click", function () {
        $contextMenu.hide();
    });

    $(document).on("click", ".menu-action", function (e) {
        e.preventDefault();

        const $this = $(this);
        const action = $this.data("action");
        const url = $this.data("url");
        const modalSelector = $this.data("modal");

        if (!selectedId || !url || !modalSelector) return;

        if (action === "view" || action === "edit") {
            $.post(url, {
                id: selectedId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            })
                .done((data) => {
                    $("#dynamicModalContainer").html(data);
                    $(modalSelector).modal("show");
                })
                .fail(() => {
                    showAlert("error", "Error!", "Failed to load data.");
                });
        } else if (action === "delete") {
            showConfirmModal(
                "Are you sure?",
                "Do you really want to delete this Record?",
                function () {
                    // Set session first
                    $.ajax({
                        url: "/set-session-id",
                        method: "POST",
                        data: {
                            id: selectedId,
                            _token: $('meta[name="csrf-token"]').attr(
                                "content"
                            ),
                        },
                        success: function () {
                            // Then perform the delete
                            $.ajax({
                                url: url,
                                method: "POST",
                                data: {
                                    id: selectedId,
                                    _token: $('meta[name="csrf-token"]').attr(
                                        "content"
                                    ),
                                },
                                success: function (res) {
                                    if (res.success) {
                                        showAlert(
                                            "success",
                                            "Success!",
                                            res.message
                                        );
                                    } else {
                                        showAlert(
                                            "error",
                                            "Failed!",
                                            res.message
                                        );
                                    }
                                },
                                error: function (xhr) {
                                    const msg =
                                        xhr.responseJSON?.message ||
                                        "Unexpected error.";
                                    showAlert("error", "Error!", msg);
                                },
                            });
                        },
                    });
                }
            );
        }

        $("#contextMenu").hide();
    });
});
// VIEW / EDIT / ADD BACKGROUND WHITE
document.addEventListener("DOMContentLoaded", function () {
    if (
        window.location.href.includes("Add") ||
        window.location.href.includes("View") ||
        window.location.href.includes("Edit")
    ) {
        document.body.classList.add("white-bg");
    }

    const forms = document.querySelectorAll("form");

    forms.forEach((form) => {
        form.addEventListener("button", function (e) {
            document.documentElement.setAttribute("data-disable-smooth", "");
            if (!form.checkValidity()) {
                e.preventDefault();
                form.reportValidity();

                setTimeout(() => {
                    document.documentElement.removeAttribute(
                        "data-disable-smooth"
                    );
                }, 500);
            } else {
                document.documentElement.removeAttribute("data-disable-smooth");
            }
        });
    });
});

// DELETE CONFIRMATION MODAL
function showConfirmModal(heading, message, onConfirm) {
    document.querySelector(".confirmAlertHeading").textContent = heading;
    document.querySelector(".confirmAlertText").innerHTML = message.replace(
        /\n/g,
        "<br>"
    );

    const modalEl = document.getElementById("confirmDeleteModal");
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    const okBtn = document.getElementById("confirmModalOkBtn");

    // Remove any previous listeners
    okBtn.onclick = null;

    okBtn.onclick = function () {
        modal.hide();
        if (typeof onConfirm === "function") {
            onConfirm(); // trigger the actual action (e.g., delete)
        }
    };
}

// ERROR / SUCCESS SHOW MODAL
function showAlert(type, heading, message) {
    const modalId =
        type === "success" ? "statusSuccessModal" : "statusErrorsModal";
    const headingSelector =
        type === "success" ? ".successAlertHeading" : ".errorAlertHeading";
    const textSelector =
        type === "success" ? ".successAlertText" : ".errorAlertText";

    document.querySelector(headingSelector).textContent = heading;
    document.querySelector(textSelector).innerHTML = message.replace(
        /\n/g,
        "<br>"
    );

    const modalEl = document.getElementById(modalId);
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    if (type === "success") {
        const okBtn = document.getElementById("successModalOkBtn");

        okBtn.onclick = null;

        okBtn.onclick = function () {
            const currentUrl = window.location.pathname;
            const newUrl = currentUrl.replace(/\/(Add|Edit)$/i, "/Grid");
            window.location.href = newUrl;
        };
    }
}

// ALLOW ONLY ALPHABETS
function allowOnlyAlphabets(input) {
    input.value = input.value.replace(/[^a-zA-Z ]/g, "");
}


// REUSABLE VALIDATION FUNCTION ON ADD OR UPDATE
function validateForm({ formId, fields, btn, btnText, onSuccess }) {
    const form = document.getElementById(formId);
    const Button = document.getElementById(btn);

    let isValid = true;

    fields.forEach((field) => {
        const input = document.getElementById(field.id);
        if (!input) return; // Skip if input is not found

        input.setCustomValidity("");

        // Handle file inputs separately
        let value = input.type === "file" ? input.value : input.value.trim();

        // Check if empty or skipIf value
        if (!value || (field.skipIf && value === field.skipIf)) {
            input.setCustomValidity(field.message);
            isValid = false;
        }

        // Check minimum numeric value
        if (field.min !== undefined &&!isNaN(value) &&parseFloat(value) <= field.min) {
            input.setCustomValidity(`${field.id.replace(/_/g, " ")} must be greater than ${field.min}`);
            isValid = false;
        }

        // ✅ Check maximum numeric value
        if (field.max !== undefined &&!isNaN(value) &&parseFloat(value) > field.max) {
            input.setCustomValidity(`${field.id.replace(/_/g, " ")} must be less than or equal to ${field.max}`);
            isValid = false;
        }

        // Check minimum string length
        if (field.minLength !== undefined && value.length < field.minLength) {
            input.setCustomValidity(`${field.id.replace(/_/g, " ")} must be at least ${field.minLength} characters long`);
            isValid = false;
        }

        // ✅ Check maximum string length
        if (field.maxLength !== undefined && value.length > field.maxLength) {
            input.setCustomValidity(`${field.id.replace(/_/g, " ")} must be at most ${field.maxLength} characters long`);
            isValid = false;
        }

        // ✅ Check: Email validation
        if (field.validate === "email" && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                input.setCustomValidity("Please enter a valid email address.");
                isValid = false;
            }
        }


    });

    if (!isValid) {
        form.reportValidity();
        return;
    }

    if (Button) {
        Button.disabled = true;
        if (Button.id == "add-Btn") {
            Button.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Adding ${btnText} ...`;
        } else if (Button.id == "update-Btn") {
            Button.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Updating ${btnText} ...`;
        }
    }

    if (typeof onSuccess === "function") {
        onSuccess();
    }
}

// REUSABLE SUBMIT FUNCTION ON ADD OR UPDATE
function submitFormData({ formId, btn, btnText, url, successMessage, onSuccess }) {
    const formElement = document.getElementById(formId);
    const formData = new FormData(formElement);
    const token = document.querySelector('input[name="_token"]');
    const Button = document.getElementById(btn);

    if (!token || token.value === "") {
        showAlert(
            "error",
            "Error! (75685)",
            "Something Went Wrong. Please refresh the page."
        );
        return;
    }

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        headers: {
            "X-CSRF-TOKEN": token.value,
        },
        processData: false,
        contentType: false,
        success: function (response) {
            showAlert(
                "success",
                "Success!",
                successMessage || response.message
            );
            formElement.reset();
            if (typeof onSuccess === "function") {
                onSuccess(response);
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                const response = xhr.responseJSON;

                if (response.errors) {
                    let messages = "";
                    for (let field in response.errors) {
                        messages += `<div>${response.errors[field][0]}</div>`;
                    }
                    showAlert("error", "Validation Error", messages);
                } else if (response.message) {
                    // This handles your custom 'Old password is incorrect' case
                    showAlert("error", "Validation Error", response.message);
                } else {
                    showAlert("error", "Validation Error", "Invalid input.");
                }
            } else {
                showAlert(
                    "error",
                    "Error!",
                    "Something went wrong while submitting the form."
                );
            }

            if (Button) {
                Button.disabled = false;
                if (Button.id == "add-Btn") {
                    Button.innerHTML = `Add  ${btnText}`;
                } else if (Button.id == "update-Btn") {
                    Button.innerHTML = `Update  ${btnText}`;
                }
            }
        },
    });
}

/* ============================================================
   Grid Toolbar: search, status filter, record count
   Works on any page that has #Grid table and a .grid-toolbar
   ============================================================ */
(function () {
    function applyFilter() {
        var $table = $('#Grid');
        if (!$table.length) return;
        var q = ($('#gridSearch').val() || '').toString().toLowerCase().trim();
        var status = ($('#gridStatusFilter').val() || '').toString().toLowerCase().trim();
        var $rows = $table.find('tbody > tr').not('#no-record-found');
        var visibleCount = 0;
        $rows.each(function () {
            var $row = $(this);
            var rowText = $row.text().toLowerCase();
            var matchSearch = !q || rowText.indexOf(q) !== -1;
            var matchStatus = true;
            if (status) {
                var rowStatus = ($row.find('[data-status]').data('status') || $row.find('.badge').first().text() || '').toString().toLowerCase().trim();
                matchStatus = rowStatus.indexOf(status) !== -1;
            }
            if (matchSearch && matchStatus) {
                $row.show();
                visibleCount++;
            } else {
                $row.hide();
            }
        });
        var total = $rows.length;
        $('#gridRecordCount').text('Showing ' + visibleCount + ' of ' + total);

        // Empty state row
        var $empty = $table.find('#no-record-found');
        if (visibleCount === 0 && total > 0) {
            if (!$empty.length) {
                var cols = $table.find('thead th').length || 1;
                $table.find('tbody').append('<tr id="no-record-found"><td colspan="' + cols + '" class="text-center text-muted py-4"><i class="fa-regular fa-folder-open me-2"></i>No matching records.</td></tr>');
            } else {
                $empty.find('td').html('<i class="fa-regular fa-folder-open me-2"></i>No matching records.').end().show();
            }
        } else if ($empty.length && total > 0) {
            $empty.hide();
        }
    }

    $(document).on('input', '#gridSearch', applyFilter);
    $(document).on('change', '#gridStatusFilter', applyFilter);

    $(function () {
        if ($('#Grid').length && $('.grid-toolbar').length) {
            applyFilter();
        }
    });
})();

/* ============================================================
   Schedule Builder — day toggles, time slots, JSON builder
   ============================================================ */
(function () {
    function slotRowHtml() {
        return `<div class="slot-row d-flex align-items-center gap-2 mb-2">
            <input type="time" class="form-control form-control-sm slot-from" style="max-width:130px">
            <span class="text-muted small">to</span>
            <input type="time" class="form-control form-control-sm slot-to" style="max-width:130px">
            <button type="button" class="btn btn-sm btn-outline-danger remove-slot-btn"><i class="fas fa-times"></i></button>
        </div>`;
    }

    // Toggle day on/off
    $(document).on('change', '.day-toggle', function () {
        var day     = $(this).data('day');
        var builder = $(this).data('builder');
        var prefix  = builder === 'editScheduleBuilder' ? 'edit' : 'add';
        var $slots  = $('#' + prefix + '_slots_' + day);
        if ($(this).is(':checked')) {
            $slots.removeClass('d-none');
            if ($slots.find('.slot-row').length === 0) {
                $slots.find('.slots-container').append(slotRowHtml());
            }
        } else {
            $slots.addClass('d-none');
            $slots.find('.slots-container').empty();
        }
    });

    // Add a new time slot row
    $(document).on('click', '.add-slot-btn', function () {
        var day     = $(this).data('day');
        var builder = $(this).data('builder');
        var prefix  = builder === 'editScheduleBuilder' ? 'edit' : 'add';
        $('#' + prefix + '_slots_' + day + ' .slots-container').append(slotRowHtml());
    });

    // Remove a time slot row
    $(document).on('click', '.remove-slot-btn', function () {
        var $row = $(this).closest('.slot-row');
        var $container = $row.closest('.slots-container');
        $row.remove();
        // If no slots left re-add an empty one so there's always one visible
        if ($container.find('.slot-row').length === 0) {
            $container.append(slotRowHtml());
        }
    });

    // Build JSON from the builder and put it into the hidden input
    window.buildScheduleJson = function (builderId, inputId) {
        var schedule = {};
        var days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        days.forEach(function (day) {
            var prefix = builderId === 'editScheduleBuilder' ? 'edit' : 'add';
            var $toggle = $('#' + prefix + '_day_' + day);
            if (!$toggle.is(':checked')) return;
            var slots = [];
            $('#' + prefix + '_slots_' + day + ' .slot-row').each(function () {
                var from = $(this).find('.slot-from').val().trim();
                var to   = $(this).find('.slot-to').val().trim();
                if (from && to) slots.push(from + '-' + to);
            });
            if (slots.length) schedule[day] = slots;
        });
        $('#' + inputId).val(JSON.stringify(schedule));
    };
})();
