@extends('layouts.adminlte')

@section('title', 'Executive Dashboard')
@section('page-title', 'Property & Asset Management Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@push('styles')
<style>
    :root {
        --gov-navy: #0b2e6b;
        --gov-navy-dark: #071f4a;
        --gov-blue: #14539a;
        --gov-gold: #d97706;
        --gov-gold-soft: #fef3c7;
        --gov-slate-900: #0f172a;
        --gov-slate-700: #334155;
        --gov-slate-500: #64748b;
        --gov-slate-200: #e2e8f0;
        --gov-bg-soft: #f8fafc;
    }

    /* Official Government Masthead Banner */
    .gov-masthead {
        background: linear-gradient(135deg, var(--gov-navy-dark) 0%, var(--gov-navy) 60%, var(--gov-blue) 100%);
        color: #ffffff;
        border-radius: 6px;
        border-bottom: 4px solid var(--gov-gold);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 12px rgba(11, 46, 107, 0.14);
        position: relative;
        overflow: hidden;
    }

    .gov-masthead::after {
        content: "";
        position: absolute;
        right: -40px;
        top: -40px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }

    .gov-seal {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid rgba(245, 158, 11, 0.9);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gov-seal img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .gov-republic-label {
        font-size: 0.72rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #cbd5e1;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .gov-agency-title {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        margin: 0;
        line-height: 1.25;
        color: #ffffff;
    }

    .gov-agency-subtitle {
        font-size: 0.85rem;
        color: #e2e8f0;
        margin: 2px 0 0 0;
    }

    .gov-meta-pill {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 4px;
        padding: 0.35rem 0.75rem;
        font-size: 0.78rem;
        color: #f8fafc;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Filter & Readiness Toolbar */
    .gov-toolbar {
        background: #ffffff;
        border: 1px solid var(--gov-slate-200);
        border-radius: 6px;
        padding: 0.85rem 1.25rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .gov-toolbar label {
        color: var(--gov-slate-700);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .gov-scope-badge {
        background-color: #eff6ff;
        color: var(--gov-navy);
        border: 1px solid #bfdbfe;
        font-weight: 600;
        font-size: 0.78rem;
        padding: 0.35rem 0.7rem;
        border-radius: 4px;
    }

    /* Executive KPI Cards */
    .gov-kpi-card {
        background: #ffffff;
        border: 1px solid var(--gov-slate-200);
        border-top: 4px solid var(--gov-navy);
        border-radius: 6px;
        padding: 1.1rem 1.2rem 0.85rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: calc(100% - 1.25rem);
        text-decoration: none !important;
        color: inherit;
    }

    .gov-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        color: inherit;
    }

    .gov-kpi-card.kpi-navy { border-top-color: var(--gov-navy); }
    .gov-kpi-card.kpi-success { border-top-color: #15803d; }
    .gov-kpi-card.kpi-danger { border-top-color: #b91c1c; }
    .gov-kpi-card.kpi-gold { border-top-color: var(--gov-gold); }

    .gov-kpi-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gov-slate-500);
        margin-bottom: 0.35rem;
    }

    .gov-kpi-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--gov-slate-900);
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .gov-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .kpi-navy .gov-kpi-icon { background: #eff6ff; color: var(--gov-navy); }
    .kpi-success .gov-kpi-icon { background: #dcfce7; color: #15803d; }
    .kpi-danger .gov-kpi-icon { background: #fee2e2; color: #b91c1c; }
    .kpi-gold .gov-kpi-icon { background: #fef3c7; color: #b45309; }

    .gov-kpi-footer {
        margin-top: 0.85rem;
        padding-top: 0.6rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.78rem;
        color: var(--gov-slate-500);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gov-kpi-card:hover .gov-kpi-link {
        color: var(--gov-navy);
        text-decoration: underline;
    }

    /* Official Cards & Tables */
    .gov-card {
        border: 1px solid var(--gov-slate-200);
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        background: #ffffff;
        margin-bottom: 1.25rem;
    }

    .gov-card .card-header {
        background-color: var(--gov-bg-soft);
        border-bottom: 1px solid var(--gov-slate-200);
        padding: 0.85rem 1.15rem;
    }

    /* Prevent AdminLTE clearfix ::after from acting as a 3rd flex child */
    .gov-card .card-header::after,
    .gov-card .card-footer::after {
        display: none !important;
        content: none !important;
    }

    .btn-gov-primary {
        background-color: var(--gov-navy);
        border-color: var(--gov-navy);
        color: #ffffff;
    }

    .btn-gov-primary:hover,
    .btn-gov-primary:focus {
        background-color: var(--gov-navy-dark);
        border-color: var(--gov-navy-dark);
        color: #ffffff;
    }

    .btn-gov-outline {
        color: var(--gov-navy);
        border-color: #cbd5e1;
        background-color: #ffffff;
    }

    .btn-gov-outline:hover {
        background-color: #eff6ff;
        border-color: var(--gov-navy);
        color: var(--gov-navy);
    }

    .gov-card .card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gov-slate-900);
        letter-spacing: 0.01em;
    }

    .gov-table thead th {
        background-color: #f1f5f9;
        color: var(--gov-slate-700);
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-top: none;
        border-bottom: 2px solid var(--gov-slate-200);
        padding: 0.7rem 1rem;
    }

    .gov-table tbody td {
        vertical-align: middle;
        padding: 0.75rem 1rem;
        border-color: #f1f5f9;
        font-size: 0.88rem;
    }

    .gov-asset-tag {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gov-navy);
        background: #eff6ff;
        border: 1px solid #dbeafe;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
    }

    .gov-readiness-box {
        background: var(--gov-bg-soft);
        border: 1px solid var(--gov-slate-200);
        border-radius: 5px;
        padding: 0.85rem 1rem;
        margin-bottom: 1rem;
    }

    .gov-quick-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.65rem 0.9rem;
        border: 1px solid var(--gov-slate-200);
        border-radius: 5px;
        color: var(--gov-slate-700);
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease;
        margin-bottom: 0.5rem;
    }

    .gov-quick-link:last-child {
        margin-bottom: 0;
    }

    .gov-quick-link:hover {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: var(--gov-navy);
    }

    .gov-compliance-note {
        font-size: 0.78rem;
        color: var(--gov-slate-500);
        border-top: 1px solid var(--gov-slate-200);
        padding-top: 0.75rem;
        margin-top: 0.5rem;
    }

    @media print {
        .main-sidebar, .main-header, .gov-no-print, .content-header {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            background: #ffffff !important;
        }
        .gov-masthead {
            background: #0b2e6b !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endpush

@section('content')
@php
    $operationalRate = $totalEquipment > 0 ? round(($workingCount / $totalEquipment) * 100, 1) : 0;
    $brokenRate = $totalEquipment > 0 ? round(($brokenCount / $totalEquipment) * 100, 1) : 0;
@endphp

<!-- Official Government Masthead -->
<div class="gov-masthead">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between">
        <div class="d-flex align-items-center mb-3 mb-lg-0">
            <div class="gov-seal mr-3">
                <img src="{{ asset('images/santa-cruz-seal.jpg') }}" alt="Municipality of Santa Cruz Seal">
            </div>
            <div>
                <div class="gov-republic-label">Republic of the Philippines &bull; Province of Laguna</div>
                <h2 class="gov-agency-title">Municipality of Santa Cruz</h2>
                <p class="gov-agency-subtitle">Municipal Information Systems Office (MISO) &bull; Official Equipment Accountability Dashboard</p>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <span class="gov-meta-pill">
                <i class="far fa-calendar-alt text-warning"></i>
                <span id="gov-live-clock">{{ now()->format('M d, Y • h:i A') }}</span>
            </span>
        </div>
    </div>
</div>

<!-- Office / Department Filter & Readiness Toolbar -->
<div class="gov-toolbar gov-no-print">
    <div class="row align-items-center">
        <div class="col-lg-8 mb-2 mb-lg-0">
            <form method="GET" action="{{ route('dashboard') }}" class="form-inline flex-wrap" style="gap: 8px;">
                <label for="dept-filter" class="mb-0 mr-1">
                    <i class="fas fa-building mr-1 text-primary"></i> Office / Department:
                </label>
                <select name="department" id="dept-filter" class="form-control form-control-sm" style="min-width: 240px;" onchange="this.form.submit()">
                    <option value="">All Municipal Offices / Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ $department === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
                @if($department)
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-undo-alt mr-1"></i> Reset Filter
                    </a>
                @endif
            </form>
        </div>
        <div class="col-lg-4 text-lg-right">
            <span class="gov-scope-badge">
                <i class="fas fa-filter mr-1"></i>
                Scope: {{ $department ? $department : 'All Municipal Offices' }}
            </span>
        </div>
    </div>
</div>

<!-- Executive KPI Cards -->
<div class="row">
    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('equipment.index') }}" class="gov-kpi-card kpi-navy">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="gov-kpi-label">Total Registered Assets</div>
                    <div class="gov-kpi-value">{{ number_format($totalEquipment) }}</div>
                </div>
                <div class="gov-kpi-icon">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>
            <div class="gov-kpi-footer">
                <span>Municipal Property Registry</span>
                <span class="gov-kpi-link font-weight-bold">View Registry <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('equipment.index', ['status' => 'working']) }}" class="gov-kpi-card kpi-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="gov-kpi-label">Serviceable / Working</div>
                    <div class="gov-kpi-value">{{ number_format($workingCount) }}</div>
                </div>
                <div class="gov-kpi-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="gov-kpi-footer">
                <span><strong class="text-success">{{ $operationalRate }}%</strong> operational rate</span>
                <span class="gov-kpi-link font-weight-bold">View Working <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('equipment.index', ['status' => 'broken']) }}" class="gov-kpi-card kpi-danger">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="gov-kpi-label">For Repair / Unserviceable</div>
                    <div class="gov-kpi-value">{{ number_format($brokenCount) }}</div>
                </div>
                <div class="gov-kpi-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <div class="gov-kpi-footer">
                <span><strong class="text-danger">{{ $brokenRate }}%</strong> requires attention</span>
                <span class="gov-kpi-link font-weight-bold">View Queue <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('employees.index') }}" class="gov-kpi-card kpi-gold">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="gov-kpi-label">Accountable Personnel</div>
                    <div class="gov-kpi-value">{{ number_format($employeeCount) }}</div>
                </div>
                <div class="gov-kpi-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="gov-kpi-footer">
                <span>Registered Custodians &amp; Staff</span>
                <span class="gov-kpi-link font-weight-bold">View Directory <i class="fas fa-arrow-right ml-1"></i></span>
            </div>
        </a>
    </div>
</div>

<!-- Main Operational Grid -->
<div class="row">
    <!-- Left Column: Recent Equipment Registry with Live Status Control -->
    <div class="col-lg-8">
        <div class="card gov-card">
            <div class="card-header d-flex flex-column flex-sm-row align-items-sm-center justify-content-between" style="gap: 8px;">
                <div>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-clipboard-list mr-2 text-primary"></i>Recent Municipal Equipment Registry
                    </h3>
                </div>
                <div class="d-flex align-items-center gov-no-print" style="gap: 8px;">
                    <div class="input-group input-group-sm" style="width: 210px;">
                        <input type="text" id="dashboard-quick-search" class="form-control" placeholder="Quick filter rows...">
                        <div class="input-group-append">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                    </div>
                    <a href="{{ route('equipment.scan') }}" class="btn btn-sm btn-gov-primary font-weight-bold">
                        <i class="fas fa-qrcode mr-1"></i> Scan QR / Barcode
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover gov-table text-nowrap mb-0" id="recent-equipment-table">
                    <thead>
                        <tr>
                            <th>Property Tag / QR</th>
                            <th>Asset Description</th>
                            <th>Accountable Officer</th>
                            <th>Serviceability Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEquipment as $item)
                        <tr>
                            <td>
                                <span class="gov-asset-tag">{{ $item->barcode }}</span>
                            </td>
                            <td>
                                <strong class="text-dark">{{ $item->name }}</strong><br>
                                <small class="text-muted"><i class="fas fa-tag mr-1"></i>{{ $item->category }}</small>
                            </td>
                            <td>
                                @if($item->employee)
                                    <span class="font-weight-semibold text-dark">{{ $item->employee->name }}</span><br>
                                    <small class="text-muted"><i class="fas fa-building mr-1"></i>{{ $item->employee->department }}</small>
                                @else
                                    <span class="badge badge-secondary">Unassigned / Pool</span>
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
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-2x mb-2 d-block text-secondary"></i>
                                No municipal equipment recorded for this scope yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2 px-3">
                <small class="text-muted">Showing latest {{ $recentEquipment->count() }} registered item(s)</small>
                <a href="{{ route('equipment.index') }}" class="btn btn-xs btn-gov-outline font-weight-bold">
                    Open Full Inventory <i class="fas fa-external-link-alt ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Maintenance / Unserviceable Queue -->
        <div class="card gov-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-tools mr-2 text-danger"></i>Maintenance &amp; Repair Queue
                </h3>
                @if($brokenCount > 0)
                    <span class="badge badge-danger">{{ $brokenCount }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-3 pr-3">
                    @forelse($brokenEquipment as $broken)
                    <li class="item">
                        <div class="product-info ml-0">
                            <a href="{{ route('equipment.index', ['search' => $broken->barcode]) }}" class="product-title text-dark">
                                {{ $broken->name }}
                                <span class="badge badge-danger float-right">{{ $broken->barcode }}</span>
                            </a>
                            <span class="product-description text-muted">
                                <i class="fas fa-user-tie mr-1"></i>{{ $broken->employee ? $broken->employee->name : 'Unassigned' }}
                                @if($broken->notes) &mdash; {{ \Illuminate\Support\Str::limit($broken->notes, 60) }} @endif
                            </span>
                        </div>
                    </li>
                    @empty
                    <li class="item text-center text-muted py-3">
                        <i class="fas fa-check-circle text-success mr-1"></i>
                        All registered equipment is operational.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Right Column: Fleet Readiness, Category Summary & Quick Actions -->
    <div class="col-lg-4">
        <!-- Category Breakdown & Readiness -->
        <div class="card gov-card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-chart-bar mr-2 text-primary"></i>Asset Readiness by Category
                </h3>
            </div>
            <div class="card-body">
                <div class="gov-readiness-box">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-uppercase font-weight-bold" style="font-size: 0.74rem; color: #475569;">Overall Serviceability</span>
                        <span class="font-weight-bold text-dark">{{ $operationalRate }}%</span>
                    </div>
                    <div class="progress progress-sm" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-success" style="width: {{ $operationalRate }}%"></div>
                        <div class="progress-bar bg-danger" style="width: {{ $brokenRate }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1" style="font-size: 0.75rem; color: #64748b;">
                        <span><i class="fas fa-circle text-success mr-1" style="font-size: 0.55rem;"></i>{{ $workingCount }} Working</span>
                        <span><i class="fas fa-circle text-danger mr-1" style="font-size: 0.55rem;"></i>{{ $brokenCount }} Broken</span>
                    </div>
                </div>

                @forelse($categoryStats as $stat)
                    @php
                        $pct = $stat->total > 0 ? round(($stat->working / $stat->total) * 100) : 0;
                    @endphp
                    <div class="progress-group mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.85rem;">
                            <span class="font-weight-semibold text-dark">{{ $stat->category }}</span>
                            <span class="text-muted"><b>{{ $stat->working }}</b>/{{ $stat->total }} ({{ $pct }}%)</span>
                        </div>
                        <div class="progress progress-sm" style="height: 6px; border-radius: 3px;">
                            <div class="progress-bar {{ $pct >= 80 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger') }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0 text-center py-2">No asset categories recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Custodian Quick Actions -->
        <div class="card gov-card gov-no-print">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-compass mr-2 text-primary"></i>Custodian Quick Actions
                </h3>
            </div>
            <div class="card-body">
                <a href="{{ route('equipment.scan') }}" class="gov-quick-link">
                    <span><i class="fas fa-qrcode mr-2 text-primary"></i> Launch Barcode / QR Scanner</span>
                    <i class="fas fa-chevron-right text-muted"></i>
                </a>
                <a href="{{ route('equipment.index') }}" class="gov-quick-link">
                    <span><i class="fas fa-boxes mr-2 text-primary"></i> Manage Equipment Inventory</span>
                    <i class="fas fa-chevron-right text-muted"></i>
                </a>
                <a href="{{ route('employees.index') }}" class="gov-quick-link">
                    <span><i class="fas fa-users mr-2 text-primary"></i> Employee Accountability Directory</span>
                    <i class="fas fa-chevron-right text-muted"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="gov-compliance-note d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3">
    <span><i class="fas fa-info-circle mr-1"></i> Official Municipal Property Management System &mdash; Status updates are reflected in real time.</span>
    <span>Data Scope: {{ $department ? $department : 'All Municipal Offices' }}</span>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        // Live Philippine Standard Time / Local Clock in Masthead
        var clockEl = document.getElementById('gov-live-clock');
        if (clockEl) {
            setInterval(function () {
                var now = new Date();
                var opts = { month: 'short', day: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' };
                clockEl.textContent = now.toLocaleString('en-US', opts).replace(',', '');
            }, 30000);
        }

        // Client-side quick filter for Recent Equipment table
        var searchInput = document.getElementById('dashboard-quick-search');
        var table = document.getElementById('recent-equipment-table');
        if (searchInput && table) {
            searchInput.addEventListener('input', function () {
                var query = this.value.toLowerCase().trim();
                var rows = table.querySelectorAll('tbody tr');
                rows.forEach(function (row) {
                    if (row.cells.length <= 1) return;
                    var text = row.textContent.toLowerCase();
                    row.style.display = text.indexOf(query) !== -1 ? '' : 'none';
                });
            });
        }
    })();
</script>
@endpush
