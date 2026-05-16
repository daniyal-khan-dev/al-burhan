@extends('admin.layouts.admin')

@section('title', 'Al-Burhan-Admin | Log History')

@php
    $months = [
        1 => ['January', 'fa-snowflake'],
        2 => ['February', 'fa-heart'],
        3 => ['March', 'fa-seedling'],
        4 => ['April', 'fa-cloud-sun-rain'],
        5 => ['May', 'fa-sun'],
        6 => ['June', 'fa-umbrella-beach'],
        7 => ['July', 'fa-fire'],
        8 => ['August', 'fa-leaf'],
        9 => ['September', 'fa-tree'],
        10 => ['October', 'fa-ghost'],
        11 => ['November', 'fa-feather'],
        12 => ['December', 'fa-snowman'],
    ];
@endphp

@section('content')
    <div class="custom-cards mt-2">
        <div class="row g-4">
            <div class="col-xl-6 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div>
                        <small class="card-heading">Total Log Entries in {{ $year }}</small>
                        <h4 class="fw-bold mb-0">{{ $totalCount }}</h4>
                    </div>
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-sm-6">
                <div class="card shadow-sm p-3">
                    <div class="w-100">
                        <small class="card-heading d-block mb-1">Filter by Year</small>
                        <form method="GET" action="{{ route('admin.log_history.log_history_grid') }}"
                            class="d-flex align-items-center gap-2">
                            <select name="year" class="form-select" style="max-width: 160px;"
                                onchange="this.form.submit()">
                                @foreach ($availableYears as $y)
                                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tabel-card mt-3">
        <div class="position-relative">
            <div class="card-header">
                <span class="head-text">Log History — Month Wise ({{ $year }})</span>
            </div>

            <div class="card-body">
                <div class="month-card-grid">
                    @foreach ($months as $num => $info)
                        <a href="{{ route('admin.log_history.log_history_month', ['year' => $year, 'month' => $num]) }}"
                            class="month-card">
                            <div class="mc-icon"><i class="fa-solid {{ $info[1] }}"></i></div>
                            <h5>{{ $info[0] }}</h5>
                            <div class="mc-count"><strong>{{ $monthlyCounts[$num] }}</strong> log{{ $monthlyCounts[$num] === 1 ? '' : 's' }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
