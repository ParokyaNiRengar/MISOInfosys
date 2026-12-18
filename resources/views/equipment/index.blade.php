@extends('layouts.adminlte')

@section('title', 'Equipment Inventory')
@section('page-title', 'Municipal Equipment Inventory')

@section('breadcrumb')
    <li class="breadcrumb-item active">Equipment Inventory</li>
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

    .qr-thumb {
        padding: 3px;
        background: #ffffff;
        border: 1px solid var(--gov-slate-200);
        border-radius: 4px;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }

    .qr-thumb:hover {
        border-color: var(--gov-navy);
        transform: scale(1.05);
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
                <div class="gov-sub-kicker">Municipality of Santa Cruz, Laguna &bull; MISO Property Registry</div>
                <h2 class="gov-sub-title">Municipal Equipment Inventory</h2>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <span class="gov-meta-pill">
                <i class="fas fa-database text-warning"></i>
                <span>{{ number_format($equipment->total()) }} Total Record(s)</span>
            </span>
            <a href="{{ route('equipment.qr-stickers', request()->query()) }}" target="_blank" class="btn btn-sm btn-outline-light font-weight-bold">
                <i class="fas fa-print mr-1"></i> Print QR Stickers
            </a>
            <a href="{{ route('equipment.scan') }}" class="btn btn-sm btn-outline-light font-weight-bold">
                <i class="fas fa-qrcode mr-1"></i> Scan QR / Barcode
            </a>
            <button type="button" class="btn btn-sm btn-warning font-weight-bold text-dark" data-toggle="modal" data-target="#addEquipmentModal">
                <i class="fas fa-plus mr-1"></i> Register Equipment
            </button>
        </div>
    </div>
</div>

<!-- Search & Filter Toolbar -->
<div class="gov-toolbar">
    <form method="GET" action="{{ route('equipment.index') }}" class="form-inline flex-wrap justify-content-between" style="gap: 10px;">
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <div class="input-group input-group-sm" style="min-width: 240px;">
                <input type="text" name="search" class="form-control" placeholder="Search QR code, asset, serial, employee..." value="{{ request('search') }}">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-gov-primary"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">All Serviceability Status</option>
                <option value="working" {{ request('status') === 'working' ? 'selected' : '' }}>Serviceable / Working</option>
                <option value="broken" {{ request('status') === 'broken' ? 'selected' : '' }}>For Repair / Broken</option>
            </select>
            <select name="department" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">All Offices / Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
            @if(request('search') || request('status') || request('department'))
                <a href="{{ route('equipment.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-undo-alt mr-1"></i> Reset
                </a>
            @endif
        </div>

        <div class="text-muted small">
            @if(request('status') || request('department') || request('search'))
                <span class="badge badge-light border text-dark px-2 py-1">
                    <i class="fas fa-filter text-primary mr-1"></i> Filtered View
                </span>
            @endif
        </div>
    </form>
</div>

<!-- Equipment Registry Table -->
<div class="card gov-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-clipboard-list mr-2 text-primary"></i>Registered Municipal Equipment
        </h3>
        <small class="text-muted">
            @if($equipment->total() > 0)
                Showing {{ $equipment->firstItem() }}&ndash;{{ $equipment->lastItem() }} of {{ number_format($equipment->total()) }}
            @else
                0 records
            @endif
        </small>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover gov-table text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Property Tag / QR</th>
                    <th>Asset Description</th>
                    <th>Serial Number</th>
                    <th>Accountable Officer</th>
                    <th>Serviceability Status</th>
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
                                 data-url="{{ route('equipment.tag', $item->barcode) }}"
                                 data-print-url="{{ route('equipment.qr-stickers', ['ids' => $item->id]) }}"
                                 data-name="{{ $item->name }}"
                                 style="cursor:pointer;"
                                 title="Click to enlarge or print QR Sticker"></div>
                            <span class="gov-asset-tag">{{ $item->barcode }}</span>
                        </div>
                    </td>
                    <td>
                        <strong class="text-dark">{{ $item->name }}</strong><br>
                        <small class="text-muted"><i class="fas fa-tag mr-1"></i>{{ $item->category }}</small>
                    </td>
                    <td>
                        @if($item->serial_number)
                            <span class="text-monospace small text-dark">{{ $item->serial_number }}</span>
                        @else
                            <span class="text-muted">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        @if($item->employee)
                            <span class="font-weight-semibold text-dark">{{ $item->employee->name }}</span><br>
                            <small class="text-muted">
                                <i class="fas fa-id-badge mr-1"></i>{{ $item->employee->employee_code }} &middot; {{ $item->employee->department }}
                            </small>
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
                    <td class="text-right">
                        <button type="button"
                                class="btn btn-xs btn-outline-primary js-edit-equipment mr-1"
                                title="Edit Equipment"
                                data-url="{{ route('equipment.update', $item) }}"
                                data-barcode="{{ $item->barcode }}"
                                data-name="{{ $item->name }}"
                                data-category="{{ $item->category }}"
                                data-serial="{{ $item->serial_number }}"
                                data-employee-id="{{ $item->employee_id ?? '' }}"
                                data-is-broken="{{ $item->is_broken ? '1' : '0' }}"
                                data-notes="{{ $item->notes }}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('equipment.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this equipment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete Equipment">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x mb-2 d-block text-secondary"></i>
                        No equipment records match the current filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($equipment->hasPages())
    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2 px-3">
        <small class="text-muted">Page {{ $equipment->currentPage() }} of {{ $equipment->lastPage() }}</small>
        <div>
            {{ $equipment->links('pagination::bootstrap-4') }}
        </div>
    </div>
    @endif
</div>

<!-- Add Equipment Modal -->
<div class="modal fade" id="addEquipmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('equipment.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header gov-modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Register Municipal Equipment</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Property Tag / QR Code <small class="text-muted">(leave blank to auto-generate)</small></label>
                    <input type="text" name="barcode" class="form-control" placeholder="Auto-generated if left blank (e.g. MUN-{{ date('Y') }}-XXXX)">
                </div>
                <div class="form-group">
                    <label>Equipment Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Category <span class="text-danger">*</span></label>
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
                    <label>Accountable Officer / Employee</label>
                    <select name="employee_id" class="form-control">
                        <option value="">-- Unassigned / Property Pool --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->name }} ({{ $emp->department }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="d-block">Serviceability Status</label>
                    <div class="status-slider-wrap">
                        <label class="status-switch">
                            <input type="checkbox" name="is_broken" value="1">
                            <span class="status-slider"></span>
                        </label>
                        <span class="text-muted small">Slide left if Broken / For Repair</span>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Remarks / Notes</label>
                    <textarea name="notes" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-gov-primary"><i class="fas fa-save mr-1"></i> Save Equipment</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Equipment Modal -->
<div class="modal fade" id="editEquipmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editEquipmentForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header gov-modal-header">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Update Equipment Record</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Property Tag / QR Code <span class="text-danger">*</span></label>
                    <input type="text" name="barcode" id="editBarcode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Equipment Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Category <span class="text-danger">*</span></label>
                        <select name="category" id="editCategory" class="form-control" required>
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
                        <input type="text" name="serial_number" id="editSerial" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Accountable Officer / Employee</label>
                    <select name="employee_id" id="editEmployeeId" class="form-control">
                        <option value="">-- Unassigned / Property Pool --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->name }} ({{ $emp->department }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="d-block">Serviceability Status</label>
                    <div class="status-slider-wrap">
                        <label class="status-switch">
                            <input type="checkbox" name="is_broken" id="editIsBroken" value="1">
                            <span class="status-slider"></span>
                        </label>
                        <span id="editStatusBadge" class="badge status-badge-label badge-success">Working</span>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label>Remarks / Notes</label>
                    <textarea name="notes" id="editNotes" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-gov-primary"><i class="fas fa-save mr-1"></i> Update Record</button>
            </div>
        </form>
    </div>
</div>

<!-- QR Code Preview Modal -->
<div class="modal fade" id="qrPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header gov-modal-header">
                <h5 class="modal-title" id="qrModalTitle">Equipment QR Code</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body d-flex flex-column align-items-center py-4">
                <div id="qrModalCanvas" class="mb-3 p-2 bg-white border rounded"></div>
                <span id="qrModalCode" class="gov-asset-tag mb-2"></span>
                <small class="text-muted">Scan with any mobile camera to view property info</small>
            </div>
            <div class="modal-footer justify-content-between">
                <a href="#" id="qrModalTagLink" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-external-link-alt mr-1"></i> Open Tag
                </a>
                <a href="#" id="qrModalPrintLink" target="_blank" class="btn btn-sm btn-gov-primary">
                    <i class="fas fa-print mr-1"></i> Print Sticker
                </a>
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
        var url = $(this).data('url') || $(this).data('code');
        new QRCode(this, {
            text: String(url),
            width: 40,
            height: 40,
            correctLevel: QRCode.CorrectLevel.M
        });
    });

    $(document).on('click', '.qr-thumb', function () {
        var code = String($(this).data('code'));
        var url = String($(this).data('url') || code);
        var printUrl = String($(this).data('print-url') || '#');
        var name = $(this).data('name');
        $('#qrModalTitle').text(name);
        $('#qrModalCode').text(code);
        $('#qrModalTagLink').attr('href', url);
        $('#qrModalPrintLink').attr('href', printUrl);
        $('#qrModalCanvas').empty();
        new QRCode(document.getElementById('qrModalCanvas'), {
            text: url,
            width: 200,
            height: 200,
            correctLevel: QRCode.CorrectLevel.H
        });
        $('#qrPreviewModal').modal('show');
    });

    function syncEditStatusBadge() {
        var isBroken = $('#editIsBroken').is(':checked');
        var $badge = $('#editStatusBadge');
        if (isBroken) {
            $badge.removeClass('badge-success').addClass('badge-danger').text('Broken');
        } else {
            $badge.removeClass('badge-danger').addClass('badge-success').text('Working');
        }
    }

    $('#editIsBroken').on('change', syncEditStatusBadge);

    $(document).on('click', '.js-edit-equipment', function () {
        var $btn = $(this);
        $('#editEquipmentForm').attr('action', $btn.data('url'));
        $('#editBarcode').val($btn.data('barcode'));
        $('#editName').val($btn.data('name'));
        $('#editCategory').val($btn.data('category'));
        $('#editSerial').val($btn.data('serial') || '');
        $('#editEmployeeId').val($btn.data('employee-id') || '');
        $('#editNotes').val($btn.data('notes') || '');
        $('#editIsBroken').prop('checked', String($btn.data('is-broken')) === '1');
        syncEditStatusBadge();
        $('#editEquipmentModal').modal('show');
    });

    if (new URLSearchParams(window.location.search).get('register') === '1') {
        $('#addEquipmentModal').modal('show');
    }
});
</script>
@endpush
