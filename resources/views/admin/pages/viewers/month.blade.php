@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin | Viewers ' . $monthName)

@section('content')
    <div class="d-flex align-items-center gap-2 mb-3">
        <a href="{{ route('admin.viewers.viewers_grid', ['year' => $year]) }}"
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
                        <small class="card-heading">Viewers in {{ $monthName }} {{ $year }}</small>
                        <h4 class="fw-bold mb-0">{{ $viewers->count() }}</h4>
                    </div>
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-users-viewfinder"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tabel-card mt-3">
        <div class="position-relative">
            <div class="card-header">
                <span class="head-text">{{ $monthName }} {{ $year }} — Viewers</span>
            </div>

            <div class="grid-toolbar">
                <div class="gt-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="gridSearch" placeholder="Search viewers...">
                </div>
                <div class="gt-filter">
                    <select id="gridStatusFilter">
                        <option value="">All Devices</option>
                        <option value="mobile">Mobile</option>
                        <option value="desktop">Desktop</option>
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
                                <th>IP Address</th>
                                <th>Browser</th>
                                <th>Platform</th>
                                <th>Device</th>
                                <th>Type</th>
                                <th>Visited At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($viewers as $v)
                                <tr data-id="{{ $v->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $v->ip_address }}</td>
                                    <td>{{ Str::limit($v->browser, 30) }}</td>
                                    <td>{{ $v->platform }}</td>
                                    <td>{{ $v->device }}</td>
                                    <td>
                                        @if ($v->is_mobile)
                                            <span class="badge bg-info text-white rounded-pill p-2">Mobile</span>
                                        @else
                                            <span class="badge bg-secondary text-white rounded-pill p-2">Desktop</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($v->created_at)->format('d M Y, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr id="no-record-found">
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fa-regular fa-folder-open me-2"></i>No viewers in {{ $monthName }} {{ $year }}.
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
