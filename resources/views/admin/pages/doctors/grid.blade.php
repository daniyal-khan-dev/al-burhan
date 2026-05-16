@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin | Doctors')

@section('content')
    @include('admin.pages.doctors.add')

    <div id="dynamicModalContainer"></div>

    <div class="custom-cards mt-2">
        <div class="row g-4">
            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Total Doctors</small>
                        <h4 class="fw-bold mb-0">{{ $totalCount }}</h4>
                    </div>
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Active Doctors</small>
                        <h4 class="fw-bold mb-0">{{ $activeCount }}</h4>
                    </div>
                    <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-thumbs-up"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Inactive Doctors</small>
                        <h4 class="fw-bold mb-0">{{ $InactiveCount }}</h4>
                    </div>
                    <div class="icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tabel-card mt-3">
        <div class="position-relative">
            <div class="card-header">
                <span class="head-text">Doctors Grid</span>
                <a class="add_record" href="#" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                    <i class="fa-solid fa-plus"></i>
                    <span class="d-none d-sm-inline-block">Add New Doctor</span>
                </a>
            </div>

            <div class="grid-toolbar">
                <div class="gt-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="gridSearch" placeholder="Search doctors...">
                </div>
                <div class="gt-filter">
                    <select id="gridStatusFilter">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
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
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Specialization</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Added By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($doctors as $doctor)
                                <tr data-id="{{ $doctor->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($doctor->image)
                                            <img src="{{ asset('assets/user/img/doctors/' . $doctor->image) }}"
                                                alt="{{ $doctor->name }}"
                                                style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;">
                                        @else
                                            <span class="badge bg-secondary rounded-circle"
                                                style="width:42px;height:42px;display:inline-flex;align-items:center;justify-content:center;">
                                                <i class="fa-solid fa-user-doctor"></i>
                                            </span>
                                        @endif
                                    </td>
                                    <td><span class="fw-semibold d-block">{{ $doctor->name }}</span></td>
                                    <td>{{ $doctor->specialization }}</td>
                                    <td>
                                        <i class="fa-solid fa-star text-warning"></i>
                                        {{ rtrim(rtrim(number_format($doctor->rating, 1), '0'), '.') }}
                                    </td>
                                    <td>
                                        @if ($doctor->status === '1')
                                            <span class="badge bg-success text-white rounded-pill p-3">Active</span>
                                        @else
                                            <span class="badge bg-danger text-white rounded-pill p-3">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $doctor->added_by }}</td>
                                </tr>
                            @empty
                                <tr id="no-record-found">
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fa-regular fa-folder-open me-2"></i>No doctors found.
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

                        <a href="#" class="menu-action" data-url="/admin/doctor/view" data-action="view"
                            data-modal="#viewDoctorModal">
                            <li class="menu-link view">
                                <i class="fa-solid fa-eye"></i>
                                <div>View</div>
                            </li>
                        </a>

                        <a href="#" class="menu-action" data-url="/admin/doctor/edit" data-action="edit"
                            data-modal="#editDoctorModal">
                            <li class="menu-link edit">
                                <i class="fa-solid fa-pencil"></i>
                                <div>Edit</div>
                            </li>
                        </a>

                        <a href="#" class="menu-action" data-url="{{ route('admin.doctor.doctor_delete_api') }}"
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
