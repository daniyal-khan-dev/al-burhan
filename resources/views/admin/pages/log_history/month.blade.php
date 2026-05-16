@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin | Log History ' . $monthName)

@section('content')
    <div class="d-flex align-items-center gap-2 mb-3">
        <a href="{{ route('admin.log_history.log_history_grid', ['year' => $year]) }}"
            class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Months
        </a>
        <span class="text-muted">/ {{ $monthName }} {{ $year }}</span>
    </div>

    <div class="custom-cards mt-2">
        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Log Entries in {{ $monthName }} {{ $year }}</small>
                        <h4 class="fw-bold mb-0">{{ $logs->count() }}</h4>
                    </div>
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tabel-card mt-3">
        <div class="position-relative">
            <div class="card-header">
                <span class="head-text">{{ $monthName }} {{ $year }} — Log History</span>
            </div>

            <div class="grid-toolbar">
                <div class="gt-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="gridSearch" placeholder="Search logs (user, action, IP)...">
                </div>
                <div class="gt-count" id="gridRecordCount">Showing 0 of 0</div>
            </div>

            <div class="card-body px-0" style="margin: 0 10px">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 fixed-header-table" id="Grid" style="width: 100%;">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th>S.No.</th>
                                <th>Username</th>
                                <th>IP Address</th>
                                <th>Action</th>
                                <th>Performed At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr data-id="{{ $log->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="fw-semibold">{{ $log->username }}</span></td>
                                    <td>{{ $log->ip_address }}</td>
                                    <td>{{ $log->action }}</td>
                                    <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr id="no-record-found">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fa-regular fa-folder-open me-2"></i>No log entries in {{ $monthName }} {{ $year }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
