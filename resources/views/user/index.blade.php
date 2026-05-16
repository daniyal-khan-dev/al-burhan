<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta name="theme-color" content="#d41d22">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Al-Burhan Healthcare</title>

    <!-- FAVICONS -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/user/img/favicon/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('assets/user/img/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('assets/user/img/favicon/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/user/img/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/user/img/favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('assets/user/img/favicon/site.webmanifest') }}">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- STYLES -->
    <link rel="stylesheet" href="{{ asset('assets/user/css/style.css') }}">

    <!-- JQUERY -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body class="ab-body">

    <!-- Success Alert -->
    <div id="successAlert" class="ab-toast ab-toast-success" role="alert" aria-live="polite">
        <span class="ab-toast-icon"><i class="fa-solid fa-circle-check"></i></span>
        <span id="successAlertText" class="ab-toast-text"></span>
    </div>

    <!-- Error Alert -->
    <div id="errorAlert" class="ab-toast ab-toast-error" role="alert" aria-live="assertive">
        <span class="ab-toast-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
        <span id="errorAlertText" class="ab-toast-text"></span>
    </div>

    @if (session('error'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                showAlert("error", @json(session('error')));
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                showAlert("success", @json(session('success')));
            });
        </script>
    @endif

    <!-- Scroll-to-top -->
    <a id="scroll-top-button" data-scroll="abTopbar" href="javascript:void(0)">
        <i class="fa-solid fa-arrow-up"></i>
    </a>

    <!-- WhatsApp -->
    <div class="ab-whatsapp-float" target="_blank">
        <div class="ab-whatsapp-float-container">
            <i class="fa-brands fa-whatsapp"></i>
            <a href="https://wa.me/923141110800" target="_blank">+92 314 1110800</a>
        </div>
    </div>

    <!-- TOP BAR -->
    <div class="ab-topbar" id="abTopbar">
        <div class="ab-topbar-inner">
            <div>
                <span class="ab-info"><i class="fa-solid fa-clock"></i> 24/7 Ambulance Service</span>
                <a href="tel:+923141110800"><i class="fas fa-phone-alt"></i> +92 314 1110800</a>
                <a href="mailto:info@alburhanhealthcare.com" class="d-none d-lg-inline-flex">
                    <i class="fas fa-envelope"></i>
                    info@alburhanhealthcare.com
                </a>
            </div>

            <div class="ab-topbar-socials">
                <a><i class="fab fa-facebook-f"></i></a>
                <a><i class="fab fa-twitter"></i></a>
                <a><i class="fab fa-linkedin-in"></i></a>
                <a><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="ab-nav">
        <div class="ab-nav-inner">
            <a href="{{ route('home') }}" class="ab-logo">
                <span class="ab-logo-mark"><i class="fa-solid fa-plus"></i></span>
                <span class="ab-logo-text">
                    <strong>AL BURHAN</strong>
                    <small>Healthcare</small>
                </span>
            </a>

            <button type="button" class="ab-nav-toggle" id="abNavToggle" aria-label="Toggle menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <ul class="ab-nav-menu" id="abNavMenu">
                <li><a class="active" data-scroll="home" href="javascript:void(0)">Home</a></li>
                <li><a data-scroll="services" href="javascript:void(0)">Services</a></li>
                <li><a data-scroll="doctors" href="javascript:void(0)">Doctors</a></li>
                <li><a data-scroll="about" href="javascript:void(0)">About</a></li>
                <li><a data-scroll="testimonials" href="javascript:void(0)">Testimonials</a></li>
                <li><a data-scroll="contact-main" href="javascript:void(0)">Contact</a></li>
                <li><a data-scroll="faqs" href="javascript:void(0)">FAQs</a></li>
            </ul>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="ab-hero" id="home">
        <div class="ab-hero-blob1"></div>
        <div class="ab-hero-blob2"></div>

        <div class="ab-hero-inner">
            {{-- Left: copy + appointment shortcuts --}}
            <div>
                <span class="ab-hero-badge">
                    <span class="ab-dot"></span>
                    Trusted by 25,000+ patients across Pakistan
                </span>

                <h1>
                    Your Health,<br>
                    <span class="ab-grad">Our Priority.</span><br>
                    Care You Trust.
                </h1>

                <p class="ab-hero-sub">
                    Comprehensive medical care delivered by board-certified specialists using modern facilities and a
                    patient-first approach &mdash; every day, around the clock.
                </p>

                <div class="ab-hero-features">
                    <div class="ab-hero-feature">
                        <span class="ab-icon-box"><i class="fas fa-user-md"></i></span>
                        Qualified Specialists
                    </div>

                    <div class="ab-hero-feature">
                        <span class="ab-icon-box"><i class="fas fa-hospital"></i></span>
                        Modern Facilities
                    </div>

                    <div class="ab-hero-feature">
                        <span class="ab-icon-box"><i class="fas fa-heartbeat"></i></span>
                        Emergency Services
                    </div>

                    <div class="ab-hero-feature">
                        <span class="ab-icon-box"><i class="fas fa-hand-holding-medical"></i></span>
                        Patient-Centered Care
                    </div>
                </div>

                <div class="ab-hero-cta">
                    <a href="javascript:void(0)" data-scroll="services" class="ab-btn ab-btn-primary">
                        Explore Services <i class="fas fa-arrow-right"></i>
                    </a>

                    <a href="javascript:void(0)" data-scroll="doctors" class="ab-btn ab-btn-ghost">
                        Meet Our Doctors
                    </a>
                </div>
            </div>

            {{-- Right: appointment booking --}}
            <div class="ab-booking ab-reveal-right">
                <div class="ab-booking-card">
                    <span class="ab-booking-eyebrow"><i class="fa-solid fa-calendar-check"></i> Quick Booking</span>
                    <h3>Book Your Appointment</h3>
                    <p class="ab-booking-sub">We'll confirm your appointment within 30 minutes.</p>

                    <form method="POST" id="appointmentForm">
                        @csrf
                        <div class="ab-form-grid">
                            <div class="ab-form-group">
                                <label>First Name</label>
                                <input type="text" name="first_name" id="first_name" placeholder="John" required value="{{ old('first_name') }}">
                            </div>

                            <div class="ab-form-group">
                                <label>Last Name</label>
                                <input type="text" name="last_name" id="last_name" placeholder="Doe" required value="{{ old('last_name') }}">
                            </div>

                            <div class="ab-form-group">
                                <label>Phone No</label>
                                <input type="tel" name="phone_no" id="phone_no" placeholder="+92 300 1234567" required value="{{ old('phone_no') }}">
                            </div>

                            <div class="ab-form-group">
                                <label>Email Address</label>
                                <input type="email" name="email_Address" id="email_Address" placeholder="you@email.com" required value="{{ old('email_Address') }}">
                            </div>

                            <div class="ab-form-group">
                                <label>Select Doctor</label>
                                <select name="doctor" id="doctor" required>
                                    <option value="">— Choose Doctor —</option>
                                    @foreach ($doctors as $doc)
                                        <option
                                            value="{{ $doc->name }} ({{ $doc->specialization }})"
                                            data-schedule="{{ json_encode($doc->schedule ?? []) }}">
                                            {{ $doc->name }} — {{ $doc->specialization }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ab-form-group">
                                <label>Date &amp; Time</label>
                                <select name="appointment_slot" id="appointment_slot" required disabled>
                                    <option value="">— Select Doctor First —</option>
                                </select>
                            </div>

                            <div class="ab-form-group ab-full">
                                <label>Symptoms / Message</label>
                                <textarea name="message" id="appt_message" rows="2" placeholder="Briefly describe your symptoms"></textarea>
                            </div>
                        </div>

                        <button type="button" id="bookBtn" onclick="AppointmentValidationCheck();" class="ab-btn ab-btn-primary">
                            Book Appointment <i class="fas fa-arrow-right"></i>
                        </button>
                        <p class="ab-booking-fineprint">By booking, you agree to our terms &amp; privacy policy.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- STATS --}}
    <div class="ab-stats ab-reveal-zoom">
        <div class="ab-stats-card">
            <div class="ab-stat">
                <span class="ab-stat-icon"><i class="fas fa-users"></i></span>
                <div>
                    <div class="ab-stat-num"><span class="number" data-toggle="counter-up">12000</span>+</div>
                    <div class="ab-stat-label">Happy Patients</div>
                </div>
            </div>

            <div class="ab-stat">
                <span class="ab-stat-icon"><i class="fa-solid fa-user-doctor"></i></span>
                <div>
                    <div class="ab-stat-num"><span class="number" data-toggle="counter-up">35</span>+</div>
                    <div class="ab-stat-label">Expert Doctors</div>
                </div>
            </div>

            <div class="ab-stat">
                <span class="ab-stat-icon"><i class="fas fa-award"></i></span>
                <div>
                    <div class="ab-stat-num"><span class="number" data-toggle="counter-up">5</span>+</div>
                    <div class="ab-stat-label">Specialties</div>
                </div>
            </div>

            <div class="ab-stat">
                <span class="ab-stat-icon"><i class="fas fa-ambulance"></i></span>
                <div>
                    <div class="ab-stat-num">24/7</div>
                    <div class="ab-stat-label">Emergency Care</div>
                </div>
            </div>
        </div>
    </div>

    {{-- SERVICES --}}
    <section class="ab-section" id="services">
        <div class="ab-container">
            <div class="ab-section-head ab-reveal">
                <span class="ab-eyebrow">Our Services</span>
                <h2 class="ab-section-title">
                    Comprehensive care across <span class="ab-accent">multiple specialties</span>
                </h2>

                <p class="ab-section-sub">
                    From routine check-ups to advanced procedures &mdash; every department is staffed by board-certified
                    specialists committed to delivering exceptional outcomes.
                </p>
            </div>

            @if ($services->count() > 0)
                <div class="ab-services-grid">
                    @foreach ($services as $i => $service)
                        <div
                            class="ab-service-card {{ $i === 0 ? 'ab-feat' : '' }} ab-reveal ab-reveal-delay-{{ ($i % 4) + 1 }}">
                            <div class="ab-service-icon">
                                <i class="{{ $service->service_icon }}"></i>
                            </div>
                            <h3 class="ab-service-title">{{ $service->service_name }}</h3>
                            <p class="ab-service-desc">{{ $service->service_description }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center mt-5" style="color:var(--ab-gray);">No services available at the moment.</p>
            @endif
        </div>
    </section>

    {{-- DOCTORS --}}
    <section class="ab-section ab-section-bg-light" id="doctors">
        <div class="ab-container">
            <div class="ab-doctors-head ab-reveal">
                <div class="ab-section-head ab-left" style="max-width:520px;">
                    <span class="ab-eyebrow">Meet The Team</span>
                    <h2 class="ab-section-title ab-st-2">
                        Specialists who <span class="ab-accent">truly care</span>
                    </h2>
                    <p class="ab-section-sub">
                        Our doctors combine deep clinical expertise with a patient-first approach.
                    </p>
                </div>
            </div>

            @if ($doctors->count() === 0)
                <p class="text-center mt-5" style="color:var(--ab-gray);">No doctors available at the moment.</p>
            @else
                <div class="ab-doctors-carousel" data-visible-desktop="4" data-visible-tablet="2" data-visible-mobile="1">
                    <div class="ab-doctors-viewport">
                        <div class="ab-doctors-track">
                            @php $tones = ['red', 'navy', 'dark']; @endphp
                            @foreach ($doctors as $idx => $doc)
                                @php
                                    $imgFile = $doc->image;
                                    $tone = $tones[$idx % count($tones)];
                                @endphp
                                <div class="ab-doctor">
                                    <div class="ab-doctor-img ab-tone-{{ $tone }}">
                                        <img src="{{ asset('assets/user/img/doctors/' . $imgFile) }}" alt="{{ $doc->name }}">
                                        <span class="ab-doctor-rating"><i class="fas fa-star"></i> {{ rtrim(rtrim(number_format($doc->rating, 1), '0'), '.') }}</span>
                                    </div>

                                    <div class="ab-doctor-body">
                                        <h4>{{ $doc->name }}</h4>
                                        <p class="ab-doctor-spec">{{ $doc->specialization }}</p>
                                        <div class="ab-doctor-foot">
                                            <span class="ab-doctor-avail"><i class="fas fa-clock"></i> Available Today</span>
                                            <a href="javascript:void(0)" class="ab-doctor-book" data-scroll="home">
                                                Book <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="ab-doctors-carousel-btn">
                        <button type="button" class="ab-doc-nav ab-doc-prev" aria-label="Previous doctors" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>

                        <button type="button" class="ab-doc-nav ab-doc-next" aria-label="Next doctors">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="ab-doc-dots" aria-hidden="true"></div>
                </div>
            @endif
        </div>
    </section>

    {{-- ABOUT --}}
    <section class="ab-section" id="about">
        <div class="ab-container">
            <div class="ab-about-grid">
                <div class="ab-about-art ab-reveal-left">
                    <div class="ab-about-art-main">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>

                    <div class="ab-badge-card ab-bc-tl">
                        <span class="ab-badge-icon"><i class="fas fa-check-circle"></i></span>
                        <div>
                            <div class="ab-badge-num">Patient-First</div>
                            <div class="ab-badge-text">Trusted Care</div>
                        </div>
                    </div>

                    <div class="ab-badge-card ab-bc-br">
                        <span class="ab-badge-icon"><i class="fas fa-award"></i></span>
                        <div>
                            <div class="ab-badge-num">15+</div>
                            <div class="ab-badge-text">Years of Excellence</div>
                        </div>
                    </div>
                </div>

                <div class="ab-about-text ab-reveal-right">
                    <div class="ab-section-head ab-left">
                        <span class="ab-eyebrow">About Al Burhan</span>
                        <h2 class="ab-section-title">
                            Where <span class="ab-accent">healing</span> meets modern medicine.
                        </h2>
                    </div>

                    <p>
                        Al Burhan Health Care Clinic was founded with a mission to make world-class healthcare
                        accessible to every patient. We combine cutting-edge facilities with compassionate,
                        patient-centered care &mdash; delivering outcomes our community can trust.
                    </p>

                    <div class="ab-about-bullets">
                        <div class="ab-about-bullet"><span class="ab-check"><i class="fas fa-check"></i></span>Board-certified specialists</div>
                        <div class="ab-about-bullet"><span class="ab-check"><i class="fas fa-check"></i></span>On-site advanced diagnostics</div>
                        <div class="ab-about-bullet"><span class="ab-check"><i class="fas fa-check"></i></span>Dedicated patient coordinators</div>
                        <div class="ab-about-bullet"><span class="ab-check"><i class="fas fa-check"></i></span>Transparent &amp; affordable billing</div>
                    </div>

                    <div class="ab-about-cta">
                        <a href="javascript:void(0)" data-scroll="services" class="ab-btn ab-btn-dark">
                            Learn More <i class="fas fa-arrow-right"></i>
                        </a>

                        <a href="tel:03141110800" class="ab-tel">
                            <i class="fas fa-phone-alt" style="color:var(--ab-red);"></i> 0314 1110800
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="ab-section ab-section-bg-dark ab-testimonials" id="testimonials">
        <div class="ab-container">
            <div class="ab-section-head ab-reveal">
                <span class="ab-eyebrow">Testimonials</span>
                <h2 class="ab-section-title">
                    Loved by <span class="ab-accent">our patients</span>
                </h2>
            </div>

            @if ($testimonials->count() > 0)
                <div class="ab-testi-carousel" data-visible-desktop="3" data-visible-tablet="2"
                    data-visible-mobile="1">
                    <div class="ab-testi-viewport">
                        <div class="ab-testi-track">
                            @foreach ($testimonials as $i => $testimonial)
                                <div class="ab-testimonial">
                                    <i class="fa-solid fa-quote-left ab-quote"></i>
                                    <p class="ab-t-text">{{ $testimonial->feedback_message }}</p>
                                    <div class="ab-testimonial-foot">
                                        <div class="ab-testimonial-avatar">
                                            @if ($testimonial->user_image)
                                                <img src="{{ asset('assets/user/img/testimonial/' . $testimonial->user_image) }}" alt="{{ $testimonial->name }}">
                                            @else
                                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                            @endif
                                        </div>

                                        <div>
                                            <div class="ab-testimonial-name">{{ $testimonial->name }}</div>
                                            <div class="ab-testimonial-role">{{ $testimonial->type }}</div>
                                        </div>

                                        <div class="ab-testimonial-stars">
                                            @for ($s = 0; $s < 5; $s++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="ab-testi-carousel-btn">
                        <button type="button" class="ab-testi-nav ab-testi-prev" aria-label="Previous testimonials"
                            disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>

                        <button type="button" class="ab-testi-nav ab-testi-next" aria-label="Next testimonials">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="ab-testi-dots" aria-hidden="true"></div>
                </div>
            @else
                <p class="text-center mt-5" style="color:rgba(255,255,255,0.7);">No testimonials available at the moment.</p>
            @endif
        </div>
    </section>

    {{-- CONTACT --}}
    <section class="ab-contact" id="contact-main">
        <div class="ab-container">
            <div class="ab-section-head ab-reveal">
                <span class="ab-eyebrow">Contact Us</span>
                <h2 class="ab-section-title">
                    Get in <span class="ab-accent">touch</span>
                </h2>

                <p class="ab-section-sub">Have a question, need help booking, or want to learn more? We're here to help &mdash; reach out anytime.</p>
            </div>

            <div class="ab-contact-cards">
                <div class="ab-contact-card ab-reveal ab-reveal-delay-1">
                    <div class="ab-cc-icon"><i class="fas fa-phone-alt"></i></div>
                    <h5>Call Us</h5>
                    <a href="tel:03141110800">0314 1110800</a>
                    <a href="tel:02136631667">0213 66316 67</a>
                    <a href="tel:02136631668">0213 66316 68</a>
                </div>

                <div class="ab-contact-card ab-reveal ab-reveal-delay-2">
                    <div class="ab-cc-icon"><i class="fas fa-envelope"></i></div>
                    <h5>Email Us</h5>
                    <a href="mailto:info@alburhanhealthcare.com">info@alburhanhealthcare.com</a>
                </div>

                <div class="ab-contact-card ab-reveal ab-reveal-delay-3">
                    <div class="ab-cc-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h5>Our Address</h5>
                    <p>Hyderi Sharah-e-Sher Shah Suri, Block E, North Nazimabad Town, Karachi, Pakistan</p>
                </div>

                <div class="ab-contact-card ab-reveal ab-reveal-delay-4">
                    <div class="ab-cc-icon"><i class="fas fa-clock"></i></div>
                    <h5>Ambulance</h5>
                    <p>Available 24/7 &mdash; round-the-clock emergency response.</p>
                </div>
            </div>

            <div class="ab-contact-grid">
                <div class="ab-contact-form-card ab-reveal-left">
                    <h5>Send Your Message</h5>
                    <form id="contactForm" method="POST">
                        @csrf
                        <div class="ab-contact-form-grid">
                            <input id="name" name="name" type="text" placeholder="Full Name" oninput="allowOnlyAlphabets(this);">
                            <input id="email" name="email" type="email" placeholder="Email" oninput="validateEmailInput(event);">
                            <input id="phone" name="phone" type="text" placeholder="Phone Number" maxlength="11" oninput="allowOnlyPhoneNumber(this);">
                            <input id="subject" name="subject" type="text" placeholder="Subject">
                            <textarea id="message" name="message" cols="30" rows="4" class="ab-cf-full" placeholder="Your message"></textarea>
                            <div class="ab-cf-full">
                                <button type="button" onclick="ContactValidationCheck('add');"
                                    class="ab-btn ab-btn-primary">
                                    Send Message <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="ab-map ab-reveal-right">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3617.850206136454!2d67.03910697520263!3d24.93717237787935!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33f007fb220a7%3A0xb41096343f2d8c2e!2sAl%20Burhan%20Health%20Care%20Clinic!5e0!3m2!1sen!2s!4v1755530232148!5m2!1sen!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="ab-section" id="faqs">
        <div class="ab-container">
            <div class="ab-section-head ab-reveal">
                <span class="ab-eyebrow">FAQs</span>
                <h2 class="ab-section-title">
                    Answers to your <span class="ab-accent">questions</span>
                </h2>
            </div>

            @if ($faqs->count() > 0)
                <div class="ab-faq-list" id="abFaqList">
                    @foreach ($faqs as $i => $faq)
                        <div class="ab-faq-item ab-reveal">
                            <button type="button" class="ab-faq-q">
                                <span>{{ $faq->question }}</span>
                                <span class="ab-faq-icon"><i class="fas fa-chevron-down"></i></span>
                            </button>

                            <div class="ab-faq-a">
                                <div class="ab-faq-a-inner">{{ $faq->answer }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center mt-5" style="color:var(--ab-gray);">No FAQs available at the moment.</p>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="ab-cta-section">
        <div class="ab-cta-card ab-reveal-zoom">
            <div>
                <h3>Ready to take the next step<br>toward better health?</h3>
                <p>Book a consultation today and meet a specialist who truly listens.</p>
            </div>

            <div class="ab-cta-actions">
                <a href="javascript:void(0)" data-scroll="home" class="ab-btn ab-btn-primary">
                    Book Appointment <i class="fas fa-arrow-right"></i>
                </a>
                
                <a href="tel:03141110800" class="ab-btn ab-btn-ghost">
                    <i class="fas fa-phone-alt"></i> 0314 1110800
                </a>
            </div>
        </div>
    </section>

    {{--  INLINE SCRIPTS --}}
    <script>
        // Contact form (kept for compatibility with inner JS)
        function ContactValidationCheck() {
            if (typeof validateForm !== 'function') {
                Contactadd();
                return;
            }
            validateForm({
                formId: "contactForm",
                fields: [{
                        id: "name",
                        message: "Please enter your Name."
                    },
                    {
                        id: "email",
                        message: "Please enter your Email."
                    },
                    {
                        id: "phone",
                        message: "Please enter your Phone Number."
                    },
                    {
                        id: "subject",
                        message: "Please enter your Subject."
                    },
                    {
                        id: "message",
                        message: "Please enter your Message.",
                        minWords: 15,
                        minWordsMessage: "Message should be at least 15 words long."
                    }
                ],
                onSuccess: function() {
                    Contactadd();
                }
            });
        }

        function Contactadd() {
            if (typeof submitFormData !== 'function') return;
            submitFormData({
                formId: 'contactForm',
                url: "{{ route('contact.add_api') }}",
                successMessage: 'Message sent successfully!'
            });
        }

        function AppointmentValidationCheck() {
            if (typeof validateForm !== 'function') {
                AppointmentBook();
                return;
            }
            validateForm({
                formId: "appointmentForm",
                fields: [{
                        id: "first_name",
                        message: "Please enter your First Name."
                    },
                    {
                        id: "last_name",
                        message: "Please enter your Last Name."
                    },
                    {
                        id: "phone_no",
                        message: "Please enter your Phone Number."
                    },
                    {
                        id: "email_Address",
                        message: "Please enter your Email."
                    },
                    {
                        id: "doctor",
                        message: "Please select a Doctor."
                    },
                    {
                        id: "appointment_slot",
                        message: "Please select Date & Time."
                    }
                ],
                onSuccess: function() {
                    AppointmentBook();
                }
            });
        }

        function AppointmentBook() {
            if (typeof submitFormData !== 'function') return;
            submitFormData({
                formId: 'appointmentForm',
                url: "{{ route('appointment.book_api') }}",
                successMessage: 'Appointment requested! We will confirm shortly.'
            });
        }

        /* ── Dynamic slot dropdown ── */
        (function () {
            var DAY_ORDER  = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            var DAY_LABELS = {monday:'Monday',tuesday:'Tuesday',wednesday:'Wednesday',thursday:'Thursday',friday:'Friday',saturday:'Saturday',sunday:'Sunday'};

            function fmt24to12(t) {
                if (!t) return '';
                var parts = t.split(':');
                var h = parseInt(parts[0], 10);
                var m = parts[1] || '00';
                var ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12 || 12;
                return h + ':' + m + ' ' + ampm;
            }

            function populateSlots(schedule) {
                var $slot = document.getElementById('appointment_slot');
                $slot.innerHTML = '';

                if (!schedule || Object.keys(schedule).length === 0) {
                    var noOpt = document.createElement('option');
                    noOpt.value = '';
                    noOpt.textContent = '— No slots configured —';
                    $slot.appendChild(noOpt);
                    $slot.disabled = true;
                    return;
                }

                var placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = '— Select Slot —';
                $slot.appendChild(placeholder);

                var hasAny = false;
                DAY_ORDER.forEach(function (day) {
                    var slots = schedule[day];
                    if (!slots || !slots.length) return;

                    slots.forEach(function (slot) {
                        var parts = slot.split('-');
                        var from  = parts[0];
                        var to    = parts[1];

                        var opt = document.createElement('option');
                        opt.value = day + '-' + slot;
                        opt.textContent =
                            DAY_LABELS[day] + '  ' +
                            fmt24to12(from) + ' – ' + fmt24to12(to);

                        $slot.appendChild(opt);
                        hasAny = true;
                    });
                });

                if (!hasAny) {
                    $slot.innerHTML = '<option value="">— No slots configured —</option>';
                    $slot.disabled = true;
                } else {
                    $slot.disabled = false;
                }
            }

            function resetSlots() {
                var $slot = document.getElementById('appointment_slot');
                $slot.innerHTML = '<option value="">— Select Doctor First —</option>';
                $slot.disabled = true;
            }

            document.getElementById('doctor').addEventListener('change', function () {
                resetSlots(); // clears previous doctor slots first
                var selected = this.options[this.selectedIndex];
                if (!this.value) return;
                var raw = selected.getAttribute('data-schedule');
                var schedule = {};
                try {
                    schedule = JSON.parse(raw || '{}');
                    if (typeof schedule === 'string') {
                        schedule = JSON.parse(schedule);
                    }
                
                } catch (e) {
                    console.log('Schedule parse error:', e);
                    schedule = {};
                }
                
                populateSlots(schedule);
            });
        })();
    </script>

    <!-- FOOTER -->
    <footer class="ab-footer">
        <div class="ab-footer-inner">
            <div>
                <a href="{{ route('home') }}" class="ab-logo">
                    <span class="ab-logo-mark"><i class="fa-solid fa-plus"></i></span>
                    <span class="ab-logo-text">
                        <strong style="color:#fff;">AL BURHAN</strong>
                        <small style="color:rgba(255,255,255,0.6);">Healthcare</small>
                    </span>
                </a>
                <p>
                    Comprehensive medical care delivered with compassion. Trusted by thousands of patients across
                    Pakistan
                    for quality treatment, modern facilities, and a patient-first approach.
                </p>
                <div class="ab-footer-socials">
                    <a><i class="fab fa-facebook-f"></i></a>
                    <a><i class="fab fa-twitter"></i></a>
                    <a><i class="fab fa-linkedin-in"></i></a>
                    <a><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a data-scroll="doctors" href="javascript:void(0)">Doctors</a></li>
                    <li><a data-scroll="about" href="javascript:void(0)">About</a></li>
                    <li><a data-scroll="testimonials" href="javascript:void(0)">Testimonials</a></li>
                    <li><a data-scroll="contact-main" href="javascript:void(0)">Contact</a></li>
                    <li><a data-scroll="faqs" href="javascript:void(0)">FAQs</a></li>
                </ul>
            </div>

            <div>
                <h5>Specialties</h5>
                <ul>
                    <li><a data-scroll="services" href="javascript:void(0)">Cardiology</a></li>
                    <li><a data-scroll="services" href="javascript:void(0)">Pediatrics</a></li>
                    <li><a data-scroll="services" href="javascript:void(0)">Orthopedics</a></li>
                    <li><a data-scroll="services" href="javascript:void(0)">Gynecology</a></li>
                    <li><a data-scroll="services" href="javascript:void(0)">Dermatology</a></li>
                </ul>
            </div>

            <div>
                <h5>Get In Touch</h5>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Hyderi Sharah-e-Sher Shah Suri, Block E, North Nazimabad Town, Karachi, Pakistan</li>
                    <li><i class="fas fa-envelope"></i> info@alburhanhealthcare.com</li>
                    <li><i class="fas fa-phone-alt"></i> +92 314 1110800</li>
                    <li><i class="fa-brands fa-whatsapp"></i> +92 314 1110800</li>
                </ul>
            </div>
        </div>

        <div class="ab-footer-bottom">
            <div class="ab-footer-bottom-inner">
                <span>© {{ date('Y') }} Al Burhan Healthcare. All rights reserved.</span>
                <span>Designed with care for our patients.</span>
            </div>
        </div>
    </footer>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- FONT AWESOME -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/fontawesome.min.js" integrity="sha512-j12pXc2gXZL/JZw5Mhi6LC7lkiXL0e2h+9ZWpqhniz0DkDrO01VNlBrG3LkPBn6DgG2b8CDjzJT+lxfocsS1Vw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- CUSTOM -->
    <script src="{{ asset('assets/user/js/script.js') }}"></script>
</body>

</html>
