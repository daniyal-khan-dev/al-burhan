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
document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    var t = document.getElementById("abNavToggle");
    var m = document.getElementById("abNavMenu");
    if (t && m)
        t.addEventListener("click", function () {
            m.classList.toggle("open");
        });

    const navbar = document.querySelector(".navbar");
    const topNavbar = document.querySelector(".top_navbar");
    const scrollButton = document.getElementById("scroll-top-button");
    const navLinks = document.querySelectorAll("#abNavMenu a");

    const thresholdNav = 100;
    const thresholdScrollBtn = 200;

    // Get all sections
    const sections = [];
    navLinks.forEach((link) => {
        const id = link.getAttribute("data-scroll");
        const section = document.getElementById(id);
        if (section) {
            sections.push({ id, section, link });
        }
    });

    window.addEventListener("scroll", function () {
        const scrollY = window.scrollY;

        // 🔹 Navbar behavior
        if (scrollY > thresholdNav) {
            navbar?.classList.add("nav-scroll");
            if (topNavbar) topNavbar.style.display = "none";
        } else {
            navbar?.classList.remove("nav-scroll");
            if (topNavbar) topNavbar.style.display = "block";
        }

        // 🔹 Scroll-to-top button
        if (scrollButton) {
            if (scrollY > thresholdScrollBtn) {
                scrollButton.classList.add("show");
            } else {
                scrollButton.classList.remove("show");
            }
        }

        // 🔹 Active menu on scroll (Scroll Spy)
        let currentSection = "";

        sections.forEach(({ id, section }) => {
            const offsetTop = section.offsetTop - 120;
            const offsetHeight = section.offsetHeight;

            if (scrollY >= offsetTop && scrollY < offsetTop + offsetHeight) {
                currentSection = id;
            }
        });

        if (!currentSection && sections.length) {
            const firstSection = sections[0].section;
            if (scrollY < firstSection.offsetTop) {
                currentSection = sections[0].id;
            }
        }

        navLinks.forEach((link) => {
            link.classList.remove("active");
            if (link.getAttribute("data-scroll") === currentSection) {
                link.classList.add("active");
            }
        });
    });

    // 🔹 Click scroll (smooth)
    navLinks.forEach((link) => {
        link.addEventListener("click", function () {
            const targetId = this.getAttribute("data-scroll");
            const target = document.getElementById(targetId);

            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 100,
                    behavior: "smooth",
                });
            }
        });
    });

    // FAQ accordion
    document.querySelectorAll(".ab-faq-item .ab-faq-q").forEach(function (btn) {
        btn.addEventListener("click", function () {
            var item = btn.closest(".ab-faq-item");
            item.classList.toggle("open");
        });
    });

    // Smooth scroll for [data-scroll]
    document.querySelectorAll("[data-scroll]").forEach(function (el) {
        el.addEventListener("click", function (e) {
            var id = el.getAttribute("data-scroll");
            var t = document.getElementById(id);
            if (t) {
                e.preventDefault();
                var top =
                    t.getBoundingClientRect().top + window.pageYOffset - 90;
                window.scrollTo({
                    top: top,
                    behavior: "smooth",
                });
                document
                    .querySelectorAll(".ab-nav-menu a")
                    .forEach(function (n) {
                        n.classList.remove("active");
                    });
                var navLink = document.querySelector(
                    '.ab-nav-menu a[data-scroll="' + id + '"]',
                );
                if (navLink) navLink.classList.add("active");
            }
        });
    });
});

// ALLOW ONLY ALPHABETS
function allowOnlyAlphabets(input) {
    input.value = input.value.replace(/[^a-zA-Z ]/g, "");
}

// ALLOW ONLY NUMBERS
function allowOnlyPhoneNumber(input) {
    input.value = input.value.replace(/\D/g, "");
    if (input.value.length > 12) {
        input.value = input.value.slice(0, 12);
    }
}

// EMAIL VALIDATION
function validateEmailInput(event) {
    const input = event.target;
    input.value = input.value.replace(/[^a-zA-Z0-9@._+-]/g, "");
}

// ERROR / SUCCESS SHOW MODAL (frontend)
function showAlert(type, message) {
    const alert =
        type === "success"
            ? document.getElementById("successAlert")
            : document.getElementById("errorAlert");
    const text =
        type === "success"
            ? document.getElementById("successAlertText")
            : document.getElementById("errorAlertText");

    text.innerHTML = message;
    alert.style.display = "flex";
    // Force reflow so the transition runs after display changes
    void alert.offsetWidth;
    alert.classList.add("show");

    setTimeout(() => {
        if (type === "success") hideSuccessAlert();
        else hideErrorAlert();
    }, 5000);
}

function hideSuccessAlert() {
    const alert = document.getElementById("successAlert");
    alert.classList.remove("show");
    setTimeout(() => (alert.style.display = "none"), 200);
}

function hideErrorAlert() {
    const alert = document.getElementById("errorAlert");
    alert.classList.remove("show");
    setTimeout(() => (alert.style.display = "none"), 200);
}

// REUSABLE VALIDATION FUNCTION ON ADD OR UPDATE
function validateForm({ formId, fields, onSuccess }) {
    const form = document.getElementById(formId);
    let isValid = true;

    fields.forEach((field) => {
        const input = document.getElementById(field.id);
        if (!input) return;

        input.setCustomValidity("");

        const value = input.value.trim();

        // Skip validation if empty or has skipIf
        if (!value || (field.skipIf && value === field.skipIf)) {
            input.setCustomValidity(field.message);
            isValid = false;
            return;
        }

        // Word count validation
        if (field.minWords) {
            const wordCount = value
                .split(/\s+/)
                .filter((w) => w.length > 0).length;
            if (wordCount < field.minWords) {
                input.setCustomValidity(
                    field.minWordsMessage ||
                        `Please enter at least ${field.minWords} words.`,
                );
                isValid = false;
            }
        }
    });

    if (!isValid) {
        form.reportValidity();
        return;
    }

    if (typeof onSuccess === "function") {
        onSuccess();
    }
}

// REUSABLE SUBMIT FUNCTION ON ADD OR UPDATE
function submitFormData({ formId, url, successMessage, onSuccess }) {
    const formElement = document.getElementById(formId);
    const formData = new FormData(formElement);
    const token = document.querySelector('input[name="_token"]');

    if (!token || token.value === "") {
        showAlert('error', "Something Went Wrong. Please refresh the page.");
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
            showAlert('success', successMessage || response.message);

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
                    showAlert('error', `Validation Error ${messages}`);
                } else if (response.message) {
                    // This handles your custom 'Old password is incorrect' case
                    showAlert('error', `Validation Error ${response.messages}`);
                } else {
                    showAlert('error', `Validation Error Invalid input.`);
                }
            } else {
                showAlert('error', "Something Went Wrong. Please refresh the page.");
            }
        },
    });
}

/* ===== Doctors Carousel (infinite loop) ===== */
(function () {
    function setupOne(root) {
        const track = root.querySelector(".ab-doctors-track");
        const viewport = root.querySelector(".ab-doctors-viewport");
        const prevBtn = root.querySelector(".ab-doc-prev");
        const nextBtn = root.querySelector(".ab-doc-next");
        const dotsWrap = root.querySelector(".ab-doc-dots");
        if (!track || !viewport) return;

        // Strip any prior clones and reset listeners by re-cloning track
        const oldTrack = track;
        const newTrack = oldTrack.cloneNode(false);
        Array.from(oldTrack.children).forEach(function (child) {
            if (!child.dataset || !child.dataset.clone) {
                newTrack.appendChild(child.cloneNode(true));
            }
        });
        oldTrack.parentNode.replaceChild(newTrack, oldTrack);

        const trackEl = newTrack;
        const realItems = Array.from(trackEl.children);
        const N = realItems.length;
        if (N === 0) return;

        function visibleCount() {
            const w = window.innerWidth;
            let v;
            if (w <= 640) v = parseInt(root.dataset.visibleMobile || "1", 10);
            else if (w <= 1023)
                v = parseInt(root.dataset.visibleTablet || "2", 10);
            else v = parseInt(root.dataset.visibleDesktop || "4", 10);
            return Math.min(v, N);
        }

        const visible = visibleCount();
        const loop = N > visible;

        // Build clones for infinite loop
        if (loop) {
            // head: clone of last `visible` items, prepended
            for (let i = N - visible; i < N; i++) {
                const c = realItems[i].cloneNode(true);
                c.dataset.clone = "1";
                trackEl.insertBefore(c, trackEl.firstChild);
            }
            // tail: clone of first `visible` items, appended
            for (let i = 0; i < visible; i++) {
                const c = realItems[i].cloneNode(true);
                c.dataset.clone = "1";
                trackEl.appendChild(c);
            }
        }

        // realIndex 0..N-1 maps to track position (visible + realIndex) when loop=true
        let realIndex = 0;
        let pos = loop ? visible : 0; // position in track of leftmost visible item
        let isAnimating = false;
        let pendingDir = 0; // queued clicks during animation

        function step() {
            const first = trackEl.children[0];
            if (!first) return 0;
            const rect = first.getBoundingClientRect();
            const styles = window.getComputedStyle(trackEl);
            const gap = parseFloat(styles.columnGap || styles.gap || "0") || 0;
            return rect.width + gap;
        }

        function setTransform(animate) {
            trackEl.style.transition = animate
                ? "transform 0.55s cubic-bezier(0.22, 1, 0.36, 1)"
                : "none";
            trackEl.style.transform = "translateX(" + -pos * step() + "px)";
            if (!animate) {
                // Force reflow so the next change animates
                void trackEl.offsetWidth;
            }
        }

        function updateDots() {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = "";
            if (!loop) return;
            for (let i = 0; i < N; i++) {
                const dot = document.createElement("button");
                dot.type = "button";
                dot.className =
                    "ab-doc-dot" + (i === realIndex ? " is-active" : "");
                dot.setAttribute("aria-label", "Go to doctor " + (i + 1));
                dot.addEventListener("click", function () {
                    if (isAnimating || i === realIndex) return;
                    realIndex = i;
                    pos = visible + realIndex;
                    isAnimating = true;
                    setTransform(true);
                });
                dotsWrap.appendChild(dot);
            }
        }

        function go(dir) {
            if (!loop) return;
            if (isAnimating) {
                pendingDir = dir;
                return;
            }
            isAnimating = true;
            pos += dir;
            realIndex = (realIndex + dir + N) % N;
            setTransform(true);
            updateDots();
        }

        trackEl.addEventListener("transitionend", function (e) {
            if (e.propertyName !== "transform") return;
            isAnimating = false;
            // If we slid into a clone region, snap back to the real position
            if (loop) {
                if (pos >= visible + N) {
                    pos = visible + (pos - (visible + N));
                    setTransform(false);
                } else if (pos < visible) {
                    pos = visible + N + (pos - visible);
                    setTransform(false);
                }
            }
            if (pendingDir !== 0) {
                const d = pendingDir;
                pendingDir = 0;
                go(d);
            }
        });

        if (prevBtn) {
            prevBtn.disabled = !loop;
            prevBtn.style.display = loop ? "" : "none";
            prevBtn.addEventListener("click", function () {
                stopAuto();
                go(-1);
                startAuto();
            });
        }

        if (nextBtn) {
            nextBtn.disabled = !loop;
            nextBtn.style.display = loop ? "" : "none";
            nextBtn.addEventListener("click", function () {
                stopAuto();
                go(1);
                startAuto();
            });
        }

        // Auto-scroll every 5 seconds
        const autoMs = parseInt(root.dataset.autoplay || "5000", 10);
        let autoTimer = null;
        function startAuto() {
            if (!loop || autoMs <= 0) return;
            stopAuto();
            autoTimer = setInterval(function () {
                go(1);
            }, autoMs);
        }
        function stopAuto() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }
        root.addEventListener("mouseenter", stopAuto);
        root.addEventListener("mouseleave", startAuto);
        root.addEventListener("focusin", stopAuto);
        root.addEventListener("focusout", startAuto);
        document.addEventListener("visibilitychange", function () {
            if (document.hidden) stopAuto();
            else startAuto();
        });

        // Initial position (no animation)
        setTransform(false);
        updateDots();
        startAuto();

        return function refresh() {
            stopAuto();
            setupOne(root);
        };
    }

    function initDoctorsCarousel() {
        document
            .querySelectorAll(".ab-doctors-carousel")
            .forEach(function (root) {
                setupOne(root);

                let resizeTimer;
                window.addEventListener("resize", function () {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function () {
                        setupOne(root);
                    }, 150);
                });
            });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initDoctorsCarousel);
    } else {
        initDoctorsCarousel();
    }
})();

/* ===== Testimonials Carousel (infinite loop) ===== */
(function () {
    function setupOne(root) {
        const track = root.querySelector(".ab-testi-track");
        const viewport = root.querySelector(".ab-testi-viewport");
        const prevBtn = root.querySelector(".ab-testi-prev");
        const nextBtn = root.querySelector(".ab-testi-next");
        const dotsWrap = root.querySelector(".ab-testi-dots");
        if (!track || !viewport) return;

        const oldTrack = track;
        const newTrack = oldTrack.cloneNode(false);
        Array.from(oldTrack.children).forEach(function (child) {
            if (!child.dataset || !child.dataset.clone) {
                newTrack.appendChild(child.cloneNode(true));
            }
        });
        oldTrack.parentNode.replaceChild(newTrack, oldTrack);

        const trackEl = newTrack;
        const realItems = Array.from(trackEl.children);
        const N = realItems.length;
        if (N === 0) return;

        function visibleCount() {
            const w = window.innerWidth;
            let v;
            if (w <= 640) v = parseInt(root.dataset.visibleMobile || "1", 10);
            else if (w <= 1023)
                v = parseInt(root.dataset.visibleTablet || "2", 10);
            else v = parseInt(root.dataset.visibleDesktop || "3", 10);
            return Math.min(v, N);
        }

        const visible = visibleCount();
        const loop = N > visible;

        if (loop) {
            for (let i = N - visible; i < N; i++) {
                const c = realItems[i].cloneNode(true);
                c.dataset.clone = "1";
                trackEl.insertBefore(c, trackEl.firstChild);
            }
            for (let i = 0; i < visible; i++) {
                const c = realItems[i].cloneNode(true);
                c.dataset.clone = "1";
                trackEl.appendChild(c);
            }
        }

        let realIndex = 0;
        let pos = loop ? visible : 0;
        let isAnimating = false;
        let pendingDir = 0;

        function step() {
            const first = trackEl.children[0];
            if (!first) return 0;
            const rect = first.getBoundingClientRect();
            const styles = window.getComputedStyle(trackEl);
            const gap = parseFloat(styles.columnGap || styles.gap || "0") || 0;
            return rect.width + gap;
        }

        function setTransform(animate) {
            trackEl.style.transition = animate
                ? "transform 0.55s cubic-bezier(0.22, 1, 0.36, 1)"
                : "none";
            trackEl.style.transform = "translateX(" + -pos * step() + "px)";
            if (!animate) void trackEl.offsetWidth;
        }

        function updateDots() {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = "";
            if (!loop) return;
            for (let i = 0; i < N; i++) {
                const dot = document.createElement("button");
                dot.type = "button";
                dot.className =
                    "ab-testi-dot" + (i === realIndex ? " is-active" : "");
                dot.setAttribute("aria-label", "Go to testimonial " + (i + 1));
                dot.addEventListener("click", function () {
                    if (isAnimating || i === realIndex) return;
                    realIndex = i;
                    pos = visible + realIndex;
                    isAnimating = true;
                    setTransform(true);
                });
                dotsWrap.appendChild(dot);
            }
        }

        function go(dir) {
            if (!loop) return;
            if (isAnimating) {
                pendingDir = dir;
                return;
            }
            isAnimating = true;
            pos += dir;
            realIndex = (realIndex + dir + N) % N;
            setTransform(true);
            updateDots();
        }

        trackEl.addEventListener("transitionend", function (e) {
            if (e.propertyName !== "transform") return;
            isAnimating = false;
            if (loop) {
                if (pos >= visible + N) {
                    pos = visible + (pos - (visible + N));
                    setTransform(false);
                } else if (pos < visible) {
                    pos = visible + N + (pos - visible);
                    setTransform(false);
                }
            }

            if (pendingDir !== 0) {
                const d = pendingDir;
                pendingDir = 0;
                go(d);
            }
        });

        if (prevBtn) {
            prevBtn.disabled = !loop;
            prevBtn.style.display = loop ? "" : "none";
            prevBtn.addEventListener("click", function () {
                stopAuto();
                go(-1);
                startAuto();
            });
        }

        if (nextBtn) {
            nextBtn.disabled = !loop;
            nextBtn.style.display = loop ? "" : "none";
            nextBtn.addEventListener("click", function () {
                stopAuto();
                go(1);
                startAuto();
            });
        }

        const autoMs = parseInt(root.dataset.autoplay || "5000", 10);
        let autoTimer = null;

        function startAuto() {
            if (!loop || autoMs <= 0) return;
            stopAuto();
            autoTimer = setInterval(function () {
                go(1);
            }, autoMs);
        }

        function stopAuto() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }
        
        root.addEventListener("mouseenter", stopAuto);
        root.addEventListener("mouseleave", startAuto);
        root.addEventListener("focusin", stopAuto);
        root.addEventListener("focusout", startAuto);
        document.addEventListener("visibilitychange", function () {
            if (document.hidden) stopAuto();
            else startAuto();
        });

        setTransform(false);
        updateDots();
        startAuto();
    }

    function initTestimonialsCarousel() {
        document
            .querySelectorAll(".ab-testi-carousel")
            .forEach(function (root) {
                setupOne(root);

                let resizeTimer;
                window.addEventListener("resize", function () {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function () {
                        setupOne(root);
                    }, 150);
                });
            });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initTestimonialsCarousel);
    } else {
        initTestimonialsCarousel();
    }
})();

/* Scroll-reveal observer */
(function () {
    function initReveal() {
        const targets = document.querySelectorAll(
            ".ab-reveal, .ab-reveal-left, .ab-reveal-right, .ab-reveal-zoom",
        );
        if (!targets.length) return;

        if (!("IntersectionObserver" in window)) {
            targets.forEach((el) => el.classList.add("in-view"));
            return;
        }

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("in-view");
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: "0px 0px -40px 0px" },
        );

        targets.forEach((el) => io.observe(el));
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initReveal);
    } else {
        initReveal();
    }
})();
