<!DOCTYPE html>
<html lang="en" class=" layout-navbar-fixed layout-menu-fixed" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Al-Burhan Admin | Home')</title>
    <!-- FAVICONS -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/user/img/favicon/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/user/img/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/user/img/favicon/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/user/img/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/user/img/favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('assets/user/img/favicon/site.webmanifest') }}">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

    <!-- JQERRY - JS CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- CHART.JS + ZOOM PLUGIN (used by the dashboard analytics chart) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/hammerjs@2.0.8/hammer.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1/dist/chartjs-plugin-zoom.min.js"></script>

    <!-- BOOTSTRAP - CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- FONT AWESOME - CSS CDN-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
</head>

<body>

    <div class="main-background"></div>

    <aside class="sidebar">
        <div class="logo">
            <a class="logo-wrapper d-flex align-items-center text-decoration-none" href="#" target="_blank">
                 <span class="ab-logo-mark"><i class="fa-solid fa-plus"></i></span>
                <span class="logo-text">Al Burhan</span>
            </a>
        </div>

        <hr class="hr" />

        <div class="menu-wrapper">
            <ul class="nav flex-column pt-3">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-tv"></i>
                        <h1>Dashboard</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.user.user_gird') }}"
                        class="nav-link {{ request()->is('admin/user') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-shield"></i>
                        <h1>User</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.service.service_grid') }}"
                        class="nav-link {{ request()->is('admin/service') ? 'active' : '' }}">
                        <i class="fa-solid fa-stethoscope"></i>
                        <h1>Services</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.doctor.doctor_grid') }}"
                        class="nav-link {{ request()->is('admin/doctor*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-doctor"></i>
                        <h1>Doctors</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.appointment.appointment_grid') }}"
                        class="nav-link {{ request()->is('admin/appointment*') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-check"></i>
                        <h1>Appointments</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.testimonial.testimonial_grid') }}"
                        class="nav-link {{ request()->is('admin/testimonial') ? 'active' : '' }}">
                        <i class="fa-solid fa-quote-left"></i>
                        <h1>Testimonials</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.faqs.faqs_grid') }}"
                        class="nav-link {{ request()->is('admin/faqs') ? 'active' : '' }}">
                        <i class="fa-solid fa-circle-question"></i>
                        <span>FAQS</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.contact.contact_grid') }}"
                        class="nav-link {{ request()->is('admin/contact') ? 'active' : '' }}">
                        <i class="fa-solid fa-envelope-open-text"></i>
                        <h1>Contact</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.viewers.viewers_grid') }}"
                        class="nav-link {{ request()->is('admin/viewers*') ? 'active' : '' }}">
                        <i class="fa-solid fa-eye"></i>
                        <h1>Viewers</h1>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.log_history.log_history_grid') }}"
                        class="nav-link {{ request()->is('admin/log-history*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <h1>Log History</h1>
                    </a>
                </li>

                <li class="nav-item">
                    @auth
                        <form action="{{ route('logout.submit') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <div class="nav-link" style="padding: 11px 16px">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <h1>Logout</h1>
                                </div>
                            </button>

                        </form>
                    @endauth
                </li>
            </ul>
        </div>
    </aside>

    <div class="main-sec px-4 py-3">

        <nav class="breadcrumb-navbar">
            @php
                $route = Route::currentRouteName();
                $breadcrumb = '';

                switch ($route) {
                    case 'admin.dashboard':
                        $breadcrumb = 'Dashboard';
                        break;
                    case 'admin.user.user_gird':
                        $breadcrumb = 'Users';
                        break;
                    case 'admin.service.service_grid':
                        $breadcrumb = 'Services';
                        break;
                    case 'admin.doctor.doctor_grid':
                        $breadcrumb = 'Doctors';
                        break;
                    case 'admin.appointment.appointment_grid':
                        $breadcrumb = 'Appointments';
                        break;
                    case 'admin.testimonial.testimonial_grid':
                        $breadcrumb = 'Testimonials';
                        break;
                    case 'admin.contact.contact_grid':
                        $breadcrumb = 'Contact Queries';
                        break;
                    case 'admin.faqs.faqs_grid':
                        $breadcrumb = 'FAQS';
                        break;
                    case 'admin.viewers.viewers_grid':
                        $breadcrumb = 'Viewers';
                        break;
                    case 'admin.viewers.viewers_month':
                        $breadcrumb = 'Viewers / ' . request('month', '');
                        break;
                    case 'admin.log_history.log_history_grid':
                        $breadcrumb = 'Log History';
                        break;
                    case 'admin.log_history.log_history_month':
                        $breadcrumb = 'Log History / ' . request('month', '');
                        break;
                    default:
                        $breadcrumb = 'Page';
                        break;
                }
            @endphp


            <div class="gap-2">
                <div class="breadcrumb-1">
                    <small class="text-white-50">Admin</small>
                    <span class="text-white">/</span>
                    <small class="text-white-50">{{ $breadcrumb }}</small>
                </div>
                <div class="breadcrumb-2">
                    <h5 class="fw-bold text-white">{{ $breadcrumb }}</h5>
                </div>
            </div>



            <div class="d-flex align-items-center gap-3">
                <a href="#"
                    class="text-white fw-semibold text-decoration-none">{{ trim(Auth::user()->first_name . ' ' . Auth::user()->last_name) ?: Auth::user()->username }}</a>

                <!-- Sidebar toggler -->
                <button class="btn text-white d-xl-none" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </nav>
