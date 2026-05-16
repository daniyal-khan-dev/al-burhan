@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin | Appointments')

@section('content')
    <div id="dynamicModalContainer"></div>

    <div class="custom-cards mt-2">
        <div class="row g-4">
            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Total Appointments</small>
                        <h4 class="fw-bold mb-0">{{ $totalCount }}</h4>
                    </div>
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Pending</small>
                        <h4 class="fw-bold mb-0">{{ $pendingCount }}</h4>
                    </div>
                    <div class="icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Confirmed</small>
                        <h4 class="fw-bold mb-0">{{ $confirmedCount }}</h4>
                    </div>
                    <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-check-double"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tabel-card mt-3">
        <div class="position-relative">
            <div class="card-header">
                <span class="head-text">Appointments Grid</span>
            </div>

            <div class="grid-toolbar">
                <div class="gt-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="gridSearch" placeholder="Search appointments...">
                </div>
                <div class="gt-filter">
                    <select id="gridStatusFilter">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="gt-count" id="gridRecordCount">Showing 0 of 0</div>
            </div>

            <div class="card-body px-0" style="margin: 0 10px">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 fixed-header-table" id="Grid" style="width: 100%;">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th>S.No.</th>
                                <th>Patient</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Requested Doctor</th>
                                <th>Assigned Doctor</th>
                                <th>Scheduled</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $a)
                                <tr data-id="{{ $a->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="fw-semibold d-block">{{ $a->first_name }} {{ $a->last_name }}</span></td>
                                    <td>{{ $a->phone_no }}</td>
                                    <td>{{ Str::limit($a->email, 15) }}</td>
                                    <td>{{ Str::limit($a->requested_doctor ?? '—', 24) }}</td>
                                    <td>{{ optional($a->assignedDoctor)->name ?? '—' }}</td>
                                    <td>
                                        @if ($a->scheduled_at)
                                            {{ $a->scheduled_at->format('d M Y, h:i A') }}
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($a->status === 'confirmed')
                                            <span class="badge bg-success text-white rounded-pill p-2">Confirmed</span>
                                        @elseif ($a->status === 'cancelled')
                                            <span class="badge bg-danger text-white rounded-pill p-2">Cancelled</span>
                                        @else
                                            <span class="badge bg-warning text-white rounded-pill p-2">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr id="no-record-found">
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fa-regular fa-folder-open me-2"></i>No appointments found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="contextMenu" class="dropdown clearfix" style="position:absolute; display:none; z-index: 0;">
                    <ul class="dropdown-menu show" role="menu">
                        <div class="context-menu menu-link context-menu">
                            <div>Context Menu</div>
                        </div>

                        <a href="#" class="menu-action" data-url="/admin/appointment/view" data-action="view"
                            data-modal="#viewAppointmentModal">
                            <li class="menu-link view">
                                <i class="fa-solid fa-eye"></i>
                                <div>View</div>
                            </li>
                        </a>

                        <a href="#" class="menu-action" data-url="/admin/appointment/edit" data-action="edit"
                            data-modal="#editAppointmentModal">
                            <li class="menu-link edit">
                                <i class="fa-solid fa-pencil"></i>
                                <div>Assign / Edit</div>
                            </li>
                        </a>

                        <a href="#" class="menu-action" data-url="{{ route('admin.appointment.appointment_delete_api') }}"
                            data-action="delete" data-modal="#">
                            <li class="menu-link Delete">
                                <i class="fa-solid fa-trash"></i>
                                <div>Delete</div>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
