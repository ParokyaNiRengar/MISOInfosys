@extends('layouts.adminlte')

@section('title', 'Employees')
@section('page-title', 'Municipal Employees')

@section('breadcrumb')
    <li class="breadcrumb-item active">Employees</li>
@endsection

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <form method="GET" action="{{ route('employees.index') }}" class="form-inline mb-2 mb-md-0">
                <div class="input-group input-group-sm mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Search name, code, position..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <select name="department" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">All Offices / Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
                @if(request('search') || request('department'))
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-link">Reset</a>
                @endif
            </form>
            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addEmployeeModal">
                <i class="fas fa-user-plus mr-1"></i> Add Employee
            </button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Assigned Equipment</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td><code>{{ $emp->employee_code }}</code></td>
                    <td>
                        <strong>{{ $emp->name }}</strong><br>
                        <small class="text-muted">{{ $emp->email }}</small>
                    </td>
                    <td>{{ $emp->department }}</td>
                    <td>{{ $emp->position ?: '—' }}</td>
                    <td>
                        <span class="badge badge-info">{{ $emp->equipment_count }} Total</span>
                        <span class="badge badge-success">{{ $emp->working_equipment_count }} Working</span>
                        @if($emp->broken_equipment_count > 0)
                            <span class="badge badge-danger">{{ $emp->broken_equipment_count }} Broken</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this employee? Their equipment will become unassigned.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No employees recorded yet.</td>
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
            <div class="modal-header">
                <h5 class="modal-title">Add Municipal Employee</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Employee Code</label>
                    <input type="text" name="employee_code" class="form-control" placeholder="e.g. EMP-006" required>
                </div>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department" class="form-control" placeholder="e.g. Engineering" required>
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="position" class="form-control">
                </div>
                <div class="form-group mb-0">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Employee</button>
            </div>
        </form>
    </div>
</div>
@endsection

