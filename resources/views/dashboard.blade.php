@extends('layouts.adminlte')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Office / Department Filter -->
<div class="row mb-3">
    <div class="col-12">
        <form method="GET" action="{{ route('dashboard') }}" class="form-inline">
            <label for="dept-filter" class="mr-2 font-weight-bold"><i class="fas fa-building mr-1"></i> Office / Department:</label>
            <select name="department" id="dept-filter" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <option value="">All Offices / Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ $department === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
            @if($department)
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<!-- Small boxes (Stat box) -->
<div class="row">
    <div class="col-lg-3 col-6">
        <a href="{{ route('equipment.index') }}" class="small-box bg-info d-block text-decoration-none">
            <div class="inner">
                <h3>{{ $totalEquipment }}</h3>
                <p>Total Municipal Equipment</p>
            </div>
            <div class="icon">
                <i class="fas fa-boxes"></i>
            </div>
            <span class="small-box-footer">
                View Inventory <i class="fas fa-arrow-circle-right"></i>
            </span>
        </a>
    </div>

    <div class="col-lg-3 col-6">
        <a href="{{ route('equipment.index', ['status' => 'working']) }}" class="small-box bg-success d-block text-decoration-none">
            <div class="inner">
                <h3>{{ $workingCount }}</h3>
                <p>Working Equipment</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <span class="small-box-footer">
                View Working <i class="fas fa-arrow-circle-right"></i>
            </span>
        </a>
    </div>

    <div class="col-lg-3 col-6">
        <a href="{{ route('equipment.index', ['status' => 'broken']) }}" class="small-box bg-danger d-block text-decoration-none">
            <div class="inner">
                <h3>{{ $brokenCount }}</h3>
                <p>Broken Equipment</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <span class="small-box-footer">
                View Broken <i class="fas fa-arrow-circle-right"></i>
            </span>
        </a>
    </div>

    <div class="col-lg-3 col-6">
        <a href="{{ route('employees.index') }}" class="small-box bg-warning d-block text-decoration-none">
            <div class="inner">
                <h3>{{ $employeeCount }}</h3>
                <p>Municipal Employees</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <span class="small-box-footer">
                View Employees <i class="fas fa-arrow-circle-right"></i>
            </span>
        </a>
    </div>
</div>

<!-- Main row -->
<div class="row">
    <!-- Recent Equipment with Working/Broken Slider -->
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-laptop mr-1"></i> Recent Municipal Equipment</h3>
                <div class="card-tools">
                    <a href="{{ route('equipment.scan') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-qrcode mr-1"></i> Scan Barcode / QR
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Barcode</th>
                            <th>Equipment</th>
                            <th>Assigned Employee</th>
                            <th>Working / Broken</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEquipment as $item)
                        <tr>
                            <td><code>{{ $item->barcode }}</code></td>
                            <td>
                                <strong>{{ $item->name }}</strong><br>
                                <small class="text-muted">{{ $item->category }}</small>
                            </td>
                            <td>
                                @if($item->employee)
                                    {{ $item->employee->name }}<br>
                                    <small class="text-muted">{{ $item->employee->department }}</small>
                                @else
                                    <span class="badge badge-secondary">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <div class="status-slider-wrap">
                                    <label class="status-switch" title="Slide to toggle Working / Broken">
                                        <input type="checkbox"
                                               class="js-status-slider"
                                               data-url="{{ route('equipment.toggle-status', $item) }}"
                                               {{ $item->is_broken ? 'checked' : '' }}>
                                        <span class="status-slider"></span>
                                    </label>
                                    <span class="badge status-badge-label {{ $item->is_broken ? 'badge-danger' : 'badge-success' }}">
                                        {{ $item->is_broken ? 'Broken' : 'Working' }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No equipment recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right column: Category Summary & Broken Alerts -->
    <div class="col-lg-4">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Equipment by Category</h3>
            </div>
            <div class="card-body">
                @forelse($categoryStats as $stat)
                    @php
                        $pct = $stat->total > 0 ? round(($stat->working / $stat->total) * 100) : 0;
                    @endphp
                    <div class="progress-group">
                        {{ $stat->category }}
                        <span class="float-right"><b>{{ $stat->working }}</b>/{{ $stat->total }} working</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No categories yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-tools mr-1"></i> Broken Equipment</h3>
            </div>
            <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-2 pr-2">
                    @forelse($brokenEquipment as $broken)
                    <li class="item">
                        <div class="product-info ml-2">
                            <a href="{{ route('equipment.index', ['search' => $broken->barcode]) }}" class="product-title">
                                {{ $broken->name }}
                                <span class="badge badge-danger float-right">{{ $broken->barcode }}</span>
                            </a>
                            <span class="product-description">
                                {{ $broken->employee ? $broken->employee->name : 'Unassigned' }}
                                @if($broken->notes) — {{ \Illuminate\Support\Str::limit($broken->notes, 45) }} @endif
                            </span>
                        </div>
                    </li>
                    @empty
                    <li class="item text-center text-muted py-3">All equipment is working!</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

