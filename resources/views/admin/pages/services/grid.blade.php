@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin | Services')

@section('content')
    @include('admin.pages.services.add')

    <div id="dynamicModalContainer"></div>

    <div class="custom-cards mt-2">
        <div class="row g-4">
            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Total Services</small>
                        <h4 class="fw-bold mb-0">{{ $totalCount }}</h4>
                    </div>

                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-cogs"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Active Services</small>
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
                        <small class="card-heading">Inactive Services</small>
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
                <span class="head-text">Services Grid</span>
                
                <a class="add_record" href="#" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                    <i class="fa-solid fa-plus"></i>
                    <span class="d-none d-sm-inline-block">Add New Service</span>
                </a>
            </div>

            <div class="grid-toolbar">
                <div class="gt-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="gridSearch" placeholder="Search services...">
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
                                <th>Name</th>
                                <th>Icon</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Added By</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($services as $service)
                                <tr data-id="{{ $service->id }}">
                                    <td><span class="fw-semibold d-block">{{ $loop->iteration }}</span></td>
                                    <td><span class="fw-semibold d-block">{{ $service->service_name }}</span></td>
                                    <td>
                                        <i class="{{ $service->service_icon }}"></i>
                                    </td>
                                    <td>
                                        <span class="fw-normal d-block">{{ Str::limit($service->service_description, 50) }}</span>
                                    </td>
                                    <td>
                                        @if ($service->status === 1)
                                            <span class="badge bg-success text-white rounded-pill p-3">Active</span>
                                        @else
                                            <span class="badge bg-danger text-white rounded-pill p-3">Inactive</span>
                                        @endif
                                    </td>
                                    <td><span class="fw-semibold d-block">{{ $service->added_by }}</span></td>
                                </tr>
                            @empty
                                <tr id="no-record-found">
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fa-regular fa-folder-open me-2"></i>No services found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
            <div id="contextMenu" class="dropdown clearfix" style="position:absolute; display:none; z-index: 0;">
                <ul class="dropdown-menu show" role="menu">
                    <div class="context-menu menu-link context-menu">
                        <div>Context Menu</div>
                    </div>

                    <a href="#" class="menu-action" data-url="/admin/service/view" data-action="view"
                        data-modal="#viewServiceModal">
                        <li class="menu-link view">
                            <i class="fa-solid fa-eye"></i>
                            <div>View</div>
                        </li>
                    </a>

                    <a href="#" class="menu-action" data-url="/admin/service/edit" data-action="edit"
                        data-modal="#editServiceModal">
                        <li class="menu-link edit">
                            <i class="fa-solid fa-pencil"></i>
                            <div>Edit</div>
                        </li>
                    </a>

                       <a href="#" class="menu-action" data-url="{{ route('admin.service.service_delete_api') }}"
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
@endsection
