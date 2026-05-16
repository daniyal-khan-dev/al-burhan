@extends('admin.layouts.admin')

@section('title', 'Al-Burhan Admin || Dashboard')

@section('content')
    <div class="custom-cards mt-4">
        <div class="row g-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card shadow-sm">
                    <div>
                        <small class="card-heading">Total Visitors</small>
                        <h4 class="fw-bold mb-0">{{ number_format($stats['visitors']) }}</h4>
                        <small class="text-muted">Across all sessions</small>
                    </div>
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card shadow-sm">
                    <div>
                        <small class="card-heading">Admin Users</small>
                        <h4 class="fw-bold mb-0">{{ number_format($stats['admins']) }}</h4>
                        <small class="text-muted">Active dashboard users</small>
                    </div>
                    <div class="icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card shadow-sm">
                    <div>
                        <small class="card-heading">Appointments</small>
                        <h4 class="fw-bold mb-0">{{ number_format($stats['services']) }}</h4>
                        <small class="text-muted">Received from patients</small>
                    </div>

                    <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card shadow-sm">
                    <div>
                        <small class="card-heading">Contact Messages</small>
                        <h4 class="fw-bold mb-0">{{ number_format($stats['messages']) }}</h4>
                        <small class="text-muted">Received from visitors</small>
                    </div>
                    <div class="icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         Visitors trend chart
         ============================================================ --}}
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="db-panel chart-panel">
                <div class="db-panel-head flex-wrap gap-3">
                    <div>
                        <span class="db-panel-eyebrow">Analytics</span>
                        <h5 class="db-panel-title">Website visitors over time</h5>
                        <small class="text-muted" id="vcSubtitle">Loading…</small>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="btn-group btn-group-sm vc-range-group" role="group" aria-label="Range">
                            <button type="button" class="btn btn-outline-secondary vc-range-btn active"
                                data-range="day">Day</button>
                            <button type="button" class="btn btn-outline-secondary vc-range-btn"
                                data-range="week">Week</button>
                            <button type="button" class="btn btn-outline-secondary vc-range-btn"
                                data-range="month">Month</button>
                            <button type="button" class="btn btn-outline-secondary vc-range-btn"
                                data-range="year">Year</button>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="vcResetZoom" title="Reset zoom">
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </button>
                    </div>
                </div>

                <div class="db-panel-body">
                    <div class="vc-hint">
                        <i class="fa-solid fa-circle-info"></i>
                        Scroll to zoom · drag to pan · pinch on touch · click reset to restore
                    </div>
                    <div class="vc-canvas-wrap">
                        <canvas id="visitorsChart" height="110"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         Recent Appointments + Recent Contact Messages
         ============================================================ --}}
    <div class="row g-4 mt-1">

        {{-- Recent Appointments --}}
        <div class="col-xl-7">
            <div class="db-panel">
                <div class="db-panel-head">
                    <div>
                        <span class="db-panel-eyebrow">Bookings</span>
                        <h5 class="db-panel-title">Recent Appointments</h5>
                    </div>
                    <a href="{{ route('admin.appointment.appointment_grid') }}" class="db-panel-link">
                        View all <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="db-panel-body">
                    @forelse($recentAppointments as $appt)
                        @php
                            $status = strtolower((string) $appt->status);
                            $statusClass = match (true) {
                                str_contains($status, 'confirm') => 'bg-success',
                                str_contains($status, 'complete') => 'bg-primary',
                                str_contains($status, 'cancel') => 'bg-danger',
                                default => 'bg-warning text-dark',
                            };
                            $fullName = trim(($appt->first_name ?? '') . ' ' . ($appt->last_name ?? ''));
                        @endphp
                        <div class="appt-row">
                            <div class="appt-avatar">
                                {{ strtoupper(substr($fullName ?: '?', 0, 1)) }}
                            </div>
                            <div class="appt-body">
                                <div class="appt-top">
                                    <span class="appt-name">{{ $fullName ?: 'Unknown patient' }}</span>
                                    <span class="appt-time">{{ optional($appt->created_at)->diffForHumans() }}</span>
                                </div>
                                <div class="appt-meta">
                                    <span><i class="fa-solid fa-user-doctor"></i>
                                        {{ optional($appt->assignedDoctor)->name ?? ($appt->requested_doctor ?: '— No doctor —') }}
                                    </span>
                                    <span><i class="fa-solid fa-clock"></i>
                                        {{ $appt->scheduled_at ? $appt->scheduled_at->format('M d, Y g:i A') : ($appt->requested_slot ?: 'Not scheduled') }}
                                    </span>
                                    @if (!empty($appt->phone_no))
                                        <span><i class="fa-solid fa-phone"></i> {{ $appt->phone_no }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="badge {{ $statusClass }} appt-status">{{ ucfirst($status ?: 'pending') }}</span>
                        </div>
                    @empty
                        <div class="db-empty">
                            <i class="fa-solid fa-calendar-xmark"></i>
                            <p>No appointments yet. New bookings will show up here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Contact Messages --}}
        <div class="col-xl-5">
            <div class="db-panel">
                <div class="db-panel-head">
                    <div>
                        <span class="db-panel-eyebrow">Inbox</span>
                        <h5 class="db-panel-title">Recent Contact Messages</h5>
                    </div>
                    <a href="{{ route('admin.contact.contact_grid') }}" class="db-panel-link">
                        View all <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="db-panel-body">
                    @forelse($recentMessages as $msg)
                        <div class="msg-row">
                            <div class="msg-avatar">
                                {{ strtoupper(substr($msg->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="msg-body">
                                <div class="msg-top">
                                    <span class="msg-name">{{ $msg->name }}</span>
                                    <span class="msg-time">{{ optional($msg->created_at)->diffForHumans() }}</span>
                                </div>
                                <div class="msg-subject">{{ $msg->subject }}</div>
                                <div class="msg-text">{{ \Illuminate\Support\Str::limit($msg->message, 110) }}</div>
                                <div class="msg-meta">
                                    <span><i class="fa-solid fa-envelope"></i> {{ $msg->email }}</span>
                                    @if (!empty($msg->phone))
                                        <span><i class="fa-solid fa-phone"></i> {{ $msg->phone }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="db-empty">
                            <i class="fa-solid fa-inbox"></i>
                            <p>No contact messages yet. New enquiries will show up here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Admin Activity --}}
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="db-panel">
                <div class="db-panel-head">
                    <div>
                        <span class="db-panel-eyebrow">Audit log</span>
                        <h5 class="db-panel-title">Recent Admin Activity</h5>
                    </div>
                </div>

                <div class="db-panel-body">
                    @forelse($recentActivity as $log)
                        @php
                            $action = strtolower((string) $log->action);
                            if (str_contains($action, 'logged in')) {
                                $iconCls = 'fa-right-to-bracket';
                                $tone = 'tone-green';
                            } elseif (str_contains($action, 'logged out')) {
                                $iconCls = 'fa-right-from-bracket';
                                $tone = 'tone-gray';
                            } elseif (str_contains($action, 'added')) {
                                $iconCls = 'fa-circle-plus';
                                $tone = 'tone-blue';
                            } elseif (str_contains($action, 'updated')) {
                                $iconCls = 'fa-pen-to-square';
                                $tone = 'tone-amber';
                            } elseif (str_contains($action, 'deleted')) {
                                $iconCls = 'fa-trash';
                                $tone = 'tone-red';
                            } elseif (str_contains($action, 'viewed')) {
                                $iconCls = 'fa-eye';
                                $tone = 'tone-navy';
                            } else {
                                $iconCls = 'fa-circle-info';
                                $tone = 'tone-gray';
                            }
                        @endphp
                        <div class="act-row">
                            <span class="act-dot {{ $tone }}"><i
                                    class="fa-solid {{ $iconCls }}"></i></span>
                            <div class="act-body">
                                <div class="act-line"><strong>{{ $log->username }}</strong> &middot; {{ $log->action }}
                                </div>
                                <div class="act-meta">
                                    <span><i class="fa-solid fa-clock"></i>
                                        {{ optional($log->created_at)->diffForHumans() }}</span>
                                    <span><i class="fa-solid fa-network-wired"></i> {{ $log->ip_address }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="db-empty">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <p>No activity recorded yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         Visitors chart logic (uses Chart.js + zoom plugin loaded
         globally from the admin footer)
         ============================================================ --}}
    <script>
        (function() {
            const endpoint = "{{ route('admin.dashboard.visitors_chart') }}";
            const canvas = document.getElementById('visitorsChart');
            const subtitle = document.getElementById('vcSubtitle');
            const resetBtn = document.getElementById('vcResetZoom');
            const buttons = document.querySelectorAll('.vc-range-btn');
            if (!canvas || typeof Chart === 'undefined') return;

            const ctx = canvas.getContext('2d');

            // Build a soft red gradient for the line area fill
            const grad = ctx.createLinearGradient(0, 0, 0, 280);
            grad.addColorStop(0, 'rgba(212, 29, 34, 0.32)');
            grad.addColorStop(1, 'rgba(212, 29, 34, 0.02)');

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Visitors',
                        data: [],
                        borderColor: '#d41d22',
                        backgroundColor: grad,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#d41d22',
                        pointBorderWidth: 2,
                        tension: 0.35,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1a2440',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: (c) => '  ' + c.parsed.y.toLocaleString() + ' visitors',
                            }
                        },
                        zoom: {
                            pan: {
                                enabled: true,
                                mode: 'x',
                                modifierKey: null
                            },
                            zoom: {
                                wheel: {
                                    enabled: true
                                },
                                pinch: {
                                    enabled: true
                                },
                                drag: {
                                    enabled: false
                                },
                                mode: 'x',
                            },
                            limits: {
                                x: {
                                    min: 'original',
                                    max: 'original'
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280',
                                maxRotation: 0,
                                autoSkip: true,
                                autoSkipPadding: 12
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.06)'
                            },
                            ticks: {
                                color: '#6b7280',
                                precision: 0
                            }
                        }
                    }
                }
            });

            function setSubtitle(range, total) {
                const map = {
                    day: 'Last 30 days',
                    week: 'Last 12 weeks',
                    month: 'Last 12 months',
                    year: 'Last 5 years',
                };
                subtitle.textContent = (map[range] || '') + ' · ' +
                    Number(total || 0).toLocaleString() + ' total visitors';
            }

            function load(range) {
                subtitle.textContent = 'Loading…';
                fetch(endpoint + '?range=' + encodeURIComponent(range), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    })
                    .then(r => r.json())
                    .then(json => {
                        chart.data.labels = json.labels || [];
                        chart.data.datasets[0].data = json.data || [];
                        if (chart.resetZoom) chart.resetZoom();
                        chart.update();
                        setSubtitle(json.range || range, json.total || 0);
                    })
                    .catch(() => {
                        subtitle.textContent = 'Unable to load chart data.';
                    });
            }

            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    buttons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    load(this.dataset.range);
                });
            });

            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    if (chart.resetZoom) chart.resetZoom();
                });
            }

            // initial load
            load('day');
        })();
    </script>

@endsection
