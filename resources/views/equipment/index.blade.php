@extends('layouts.adminlte')

@section('title', 'Equipment Inventory')
@section('page-title', 'Municipal Equipment Inventory')

@section('breadcrumb')
    <li class="breadcrumb-item active">Equipment Inventory</li>
@endsection

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <form method="GET" action="{{ route('equipment.index') }}" class="form-inline mb-2 mb-md-0">
                <div class="input-group input-group-sm mr-2">
                    <input type="text" name="search" class="form-control" placeholder="Search QR code, name, employee..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="working" {{ request('status') === 'working' ? 'selected' : '' }}>Working Only</option>
                    <option value="broken" {{ request('status') === 'broken' ? 'selected' : '' }}>Broken Only</option>
                </select>
                <select name="department" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">All Offices / Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
                @if(request('search') || request('status') || request('department'))
                    <a href="{{ route('equipment.index') }}" class="btn btn-sm btn-link">Reset</a>
                @endif
            </form>

            <div>
                <a href="{{ route('equipment.scan') }}" class="btn btn-sm btn-info mr-1">
                    <i class="fas fa-qrcode mr-1"></i> Scan QR Code
                </a>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addEquipmentModal">
                    <i class="fas fa-plus mr-1"></i> Add Equipment
                </button>
            </div>
        </div>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>QR Code</th>
                    <th>Equipment</th>
                    <th>Serial #</th>
                    <th>Assigned Employee</th>
                    <th>Working / Broken</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipment as $item)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="qr-thumb mr-2"
                                 data-code="{{ $item->barcode }}"
                                 data-name="{{ $item->name }}"
                                 style="cursor:pointer;"
                                 title="Click to enlarge QR Code"></div>
                            <code>{{ $item->barcode }}</code>
                        </div>
                    </td>
                    <td>
                        <strong>{{ $item->name }}</strong><br>
                        <small class="text-muted">{{ $item->category }}</small>
                    </td>
                    <td>{{ $item->serial_number ?: '—' }}</td>
                    <td>
                        @if($item->employee)
                            {{ $item->employee->name }}<br>
                            <small class="text-muted">{{ $item->employee->employee_code }} · {{ $item->employee->department }}</small>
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
                    <td class="text-right">
                        <form action="{{ route('equipment.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this equipment?')">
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
                    <td colspan="6" class="text-center text-muted py-4">No equipment found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($equipment->hasPages())
    <div class="card-footer clearfix">
        {{ $equipment->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

<!-- Add Equipment Modal -->
<div class="modal fade" id="addEquipmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('equipment.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Municipal Equipment</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>QR Code <small class="text-muted">(leave blank to auto-generate)</small></label>
                    <input type="text" name="barcode" class="form-control" placeholder="Auto-generated if left blank">
                </div>
                <div class="form-group">
                    <label>Equipment Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <option value="IT Equipment">IT Equipment</option>
                            <option value="Office Equipment">Office Equipment</option>
                            <option value="Communication">Communication</option>
                            <option value="Surveying">Surveying</option>
                            <option value="Power">Power</option>
                            <option value="Vehicle">Vehicle</option>
                            <option value="Furniture">Furniture</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Serial Number</label>
                        <input type="text" name="serial_number" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Assign to Employee</label>
                    <select name="employee_id" class="form-control">
                        <option value="">-- Unassigned --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="d-block">Working / Broken</label>
                    <div class="status-slider-wrap">
                        <label class="status-switch">
                            <input type="checkbox" name="is_broken" value="1">
                            <span class="status-slider"></span>
                        </label>
                        <span class="text-muted small">Slide right if Broken</span>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Notes</label>
                    <textarea name="notes" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Equipment</button>
            </div>
        </form>
    </div>
</div>

<!-- QR Code Preview Modal -->
<div class="modal fade" id="qrPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalTitle">Equipment QR Code</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body d-flex flex-column align-items-center">
                <div id="qrModalCanvas" class="mb-2"></div>
                <code id="qrModalCode" class="h6"></code>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
$(function () {
    $('.qr-thumb').each(function () {
        var code = $(this).data('code');
        new QRCode(this, {
            text: String(code),
            width: 44,
            height: 44,
            correctLevel: QRCode.CorrectLevel.M
        });
    });

    $(document).on('click', '.qr-thumb', function () {
        var code = String($(this).data('code'));
        var name = $(this).data('name');
        $('#qrModalTitle').text(name);
        $('#qrModalCode').text(code);
        $('#qrModalCanvas').empty();
        new QRCode(document.getElementById('qrModalCanvas'), {
            text: code,
            width: 200,
            height: 200,
            correctLevel: QRCode.CorrectLevel.H
        });
        $('#qrPreviewModal').modal('show');
    });
});
</script>
@endpush

