@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin || User Grid')

@section('content')
    <div id="dynamicModalContainer"></div>

    <div class="custom-cards mt-2">
        <div class="row g-4">
            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Total Contact Queries</small>
                        <h4 class="fw-bold mb-0">{{ $totalCount }}</h4>
                    </div>

                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-comment-dots"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Unseen Contact Queries</small>
                        <h4 class="fw-bold mb-0">{{ $unseenCount }}</h4>
                    </div>

                    <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-envelope-open"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Seen Contact Queries</small>
                        <h4 class="fw-bold mb-0">{{ $seenCount }}</h4>
                    </div>

                    <div class="icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tabel-card mt-3">
        <div class="position-relative">
            <div class="card-header">
                <span class="head-text">Contact Queries Grid</span>
            </div>

            <div class="grid-toolbar">
                <div class="gt-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="gridSearch" placeholder="Search queries...">
                </div>
                <div class="gt-filter">
                    <select id="gridStatusFilter">
                        <option value="">All Status</option>
                        <option value="unseen">Unseen</option>
                        <option value="viewed">Viewed</option>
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
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($contactMessages as $message)
                                <tr data-id="{{ $message->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $message->name }}</td>
                                    <td>{{ $message->email }}</td>
                                    <td>{{ $message->phone }}</td>
                                    <td>{{ $message->subject }}</td>
                                    <td>
                                        @if ($message->status === '0')
                                            <span class="badge bg-danger text-white rounded-pill p-3">Unseen</span>
                                        @elseif ($message->status === '1')
                                            <span class="badge bg-primary text-white rounded-pill p-3">Viewed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr id="no-record-found">
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fa-regular fa-folder-open me-2"></i>No contact queries found.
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

                        <a href="#" class="menu-action" data-url="/admin/contact/view" data-action="view"
                            data-modal="#viewContactModal">
                            <li class="menu-link view">
                                <i class="fa-solid fa-eye"></i>
                                <div>View</div>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection
