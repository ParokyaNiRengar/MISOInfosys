@extends('layouts.adminlte')

@section('title', 'Employees')
@section('page-title', 'Municipal Employees')

@section('breadcrumb')
    <li class="breadcrumb-item active">Employees</li>
@endsection

@push('styles')
<style>
    :root {
        --gov-navy: #0b2e6b;
        --gov-navy-dark: #071f4a;
        --gov-blue: #14539a;
        --gov-gold: #d97706;
        --gov-slate-900: #0f172a;
        --gov-slate-700: #334155;
        --gov-slate-500: #64748b;
        --gov-slate-200: #e2e8f0;
        --gov-bg-soft: #f8fafc;
    }

    .gov-sub-banner {
        background: linear-gradient(135deg, var(--gov-navy-dark) 0%, var(--gov-navy) 65%, var(--gov-blue) 100%);
        color: #ffffff;
        border-radius: 6px;
        border-bottom: 4px solid var(--gov-gold);
        padding: 1rem 1.35rem;
        margin-bottom: 1.15rem;
        box-shadow: 0 4px 12px rgba(11, 46, 107, 0.12);
    }

    .gov-sub-seal {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid rgba(245, 158, 11, 0.9);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gov-sub-seal img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .gov-sub-kicker {
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #cbd5e1;
        font-weight: 600;
    }

    .gov-sub-title {
        font-size: 1.15rem;
        font-weight: 700;
        margin: 0;
        color: #ffffff;
    }

    .gov-meta-pill {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 4px;
        padding: 0.3rem 0.65rem;
        font-size: 0.78rem;
        color: #f8fafc;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .gov-toolbar {
        background: #ffffff;
        border: 1px solid var(--gov-slate-200);
        border-radius: 6px;
        padding: 0.85rem 1.15rem;
        margin-bottom: 1.15rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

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

    .gov-card .card-header::after,
    .gov-card .card-footer::after {
        display: none !important;
        content: none !important;
    }

    .gov-card .card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gov-slate-900);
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

    .gov-modal-header {
        background: linear-gradient(135deg, var(--gov-navy-dark) 0%, var(--gov-navy) 100%);
        color: #ffffff;
        border-bottom: 3px solid var(--gov-gold);
    }

    .gov-modal-header .close {
        color: #ffffff;
        opacity: 0.85;
    }
</style>
@endpush

@section('content')
<!-- Government Sub-Page Banner -->
<div class="gov-sub-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between" style="gap: 12px;">
        <div class="d-flex align-items-center">
            <div class="gov-sub-seal mr-3">
                <img src="{{ asset('images/santa-cruz-seal.jpg') }}" alt="Municipality of Santa Cruz Seal">
            </div>
            <div>
                <div class="gov-sub-kicker">Municipality of Santa Cruz, Laguna &bull; MISO Personnel Directory</div>
                <h2 class="gov-sub-title">Municipal Employees &amp; Accountable Officers</h2>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <span class="gov-meta-pill">
                <i class="fas fa-user-check text-warning"></i>
                <span>{{ number_format($employees->count()) }} Personnel</span>
            </span>
            <button type="button" class="btn btn-sm btn-warning font-weight-bold text-dark" data-toggle="modal" data-target="#addEmployeeModal">
                <i class="fas fa-user-plus mr-1"></i> Register Employee
            </button>
        </div>
    </div>
</div>

<!-- Search & Department Filter Toolbar -->
<div class="gov-toolbar">
    <form method="GET" action="{{ route('employees.index') }}" class="form-inline flex-wrap justify-content-between" style="gap: 10px;">
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <div class="input-group input-group-sm" style="min-width: 240px;">
                <input type="text" name="search" class="form-control" placeholder="Search name, code, position..." value="{{ request('search') }}">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-gov-primary"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <select name="department" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">All Offices / Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
            @if(request('search') || request('department'))
                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-undo-alt mr-1"></i> Reset
                </a>
            @endif
        </div>

        <div class="text-muted small">
            @if(request('search') || request('department'))
                <span class="badge badge-light border text-dark px-2 py-1">
                    <i class="fas fa-filter text-primary mr-1"></i> Filtered View
                </span>
            @endif
        </div>
    </form>
</div>

<!-- Employees Directory Table -->
<div class="card gov-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-address-book mr-2 text-primary"></i>Employee Accountability Directory
        </h3>
        <small class="text-muted">{{ number_format($employees->count()) }} record(s)</small>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover gov-table text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Full Name</th>
                    <th>Office / Department</th>
                    <th>Position</th>
                    <th>Assigned Equipment</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>
                        <span class="gov-asset-tag">{{ $emp->employee_code }}</span>
                    </td>
                    <td>
                        <strong class="text-dark">{{ $emp->name }}</strong>
                        @if($emp->email)
                            <br><small class="text-muted"><i class="far fa-envelope mr-1"></i>{{ $emp->email }}</small>
                        @endif
                    </td>
                    <td>
                        <i class="fas fa-building text-muted mr-1"></i>{{ $emp->department }}
                    </td>
                    <td>{{ $emp->position ?: '—' }}</td>
                    <td>
                        <span class="badge badge-info">{{ $emp->equipment_count }} Total</span>
                        <span class="badge badge-success">{{ $emp->working_equipment_count }} Working</span>
                        @if($emp->broken_equipment_count > 0)
                            <span class="badge badge-danger">{{ $emp->broken_equipment_count }} Broken</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <a href="{{ route('equipment.index', ['search' => $emp->employee_code]) }}"
                           class="btn btn-xs btn-outline-secondary mr-1"
                           title="View Assigned Equipment">
                            <i class="fas fa-boxes"></i>
                        </a>
                        <button type="button"
                                class="btn btn-xs btn-outline-primary js-edit-employee mr-1"
                                title="Edit Employee"
                                data-url="{{ route('employees.update', $emp) }}"
                                data-code="{{ $emp->employee_code }}"
                                data-name="{{ $emp->name }}"
                                data-department="{{ $emp->department }}"
                                data-position="{{ $emp->position }}"
                                data-email="{{ $emp->email }}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this employee? Their equipment will become unassigned.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-outline-danger" title="Remove Employee">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="fas fa-user-slash fa-2x mb-2 d-block text-secondary"></i>
                        No employees recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('employees.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header gov-modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus mr-2"></i>Register Municipal Employee</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Employee Code <span class="text-danger">*</span></label>
                    <input type="text" name="employee_code" class="form-control" placeholder="e.g. EMP-001" required>
                </div>
                <div class="form-group">
                    <label>Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Office / Department <span class="text-danger">*</span></label>
                        <input type="text" name="department" class="form-control" placeholder="e.g. MISO" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Position</label>
                        <input type="text" name="position" class="form-control" placeholder="e.g. IT Officer">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="name@santacruz.gov.ph">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-gov-primary"><i class="fas fa-save mr-1"></i> Save Employee</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editEmployeeForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header gov-modal-header">
                <h5 class="modal-title"><i class="fas fa-user-edit mr-2"></i>Update Employee Record</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Employee Code <span class="text-danger">*</span></label>
                    <input type="text" name="employee_code" id="editEmpCode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editEmpName" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Office / Department <span class="text-danger">*</span></label>
                        <input type="text" name="department" id="editEmpDepartment" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Position</label>
                        <input type="text" name="position" id="editEmpPosition" class="form-control">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Email</label>
                    <input type="email" name="email" id="editEmpEmail" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-gov-primary"><i class="fas fa-save mr-1"></i> Update Employee</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $(document).on('click', '.js-edit-employee', function () {
        var $btn = $(this);
        $('#editEmployeeForm').attr('action', $btn.data('url'));
        $('#editEmpCode').val($btn.data('code'));
        $('#editEmpName').val($btn.data('name'));
        $('#editEmpDepartment').val($btn.data('department'));
        $('#editEmpPosition').val($btn.data('position') || '');
        $('#editEmpEmail').val($btn.data('email') || '');
        $('#editEmployeeModal').modal('show');
    });
});
</script>
@endpush
