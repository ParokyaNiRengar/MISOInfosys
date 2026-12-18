@extends('layouts.adminlte')

@section('title', 'Scan QR Code')
@section('page-title', 'Scan QR / Barcode')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('equipment.index') }}">Equipment</a></li>
<li class="breadcrumb-item active">Scan</li>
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

    .gov-scan-placeholder-icon {
        width: 78px;
        height: 78px;
        border-radius: 16px;
        background: #eff6ff;
        color: var(--gov-navy);
        border: 1px solid #dbeafe;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.25rem;
        margin-bottom: 1.1rem;
    }

    .gov-detail-summary {
        background: var(--gov-bg-soft);
        border: 1px solid var(--gov-slate-200);
        border-left: 4px solid var(--gov-navy);
        border-radius: 6px;
        padding: 0.95rem 1.1rem;
        margin-bottom: 1.15rem;
    }

    .gov-recent-item {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .gov-recent-item:hover {
        background-color: #f8fafc;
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
                <div class="gov-sub-kicker">Municipality of Santa Cruz, Laguna &bull; MISO Asset Verification</div>
                <h2 class="gov-sub-title">QR / Barcode Property Scanner</h2>
            </div>
        </div>
        <div>
            <a href="{{ route('equipment.index') }}" class="btn btn-sm btn-outline-light font-weight-bold">
                <i class="fas fa-boxes mr-1"></i> Open Equipment Inventory
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left: Scanner Input + Camera + Recent -->
    <div class="col-lg-5">
        <div class="card gov-card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-qrcode mr-2 text-primary"></i>QR / Barcode Lookup
                </h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="barcode-input" class="font-weight-bold text-dark">Enter or Scan Property Tag</label>
                    <div class="input-group">
                        <input type="text"
                            id="barcode-input"
                            class="form-control form-control-lg"
                            placeholder="e.g. MUN-{{ date('Y') }}-0001"
                            autofocus>
                        <div class="input-group-append">
                            <button type="button" id="btn-lookup" class="btn btn-gov-primary font-weight-bold px-3">
                                <i class="fas fa-search mr-1"></i> Lookup
                            </button>
                        </div>
                    </div>
                    <small class="form-text text-muted">
                        Scan with camera below or type/paste a QR code and press Enter.
                    </small>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-dark"><i class="fas fa-camera mr-1 text-primary"></i> Camera Scanner</strong>
                    <div>
                        <button type="button" id="btn-start-camera" class="btn btn-sm btn-success font-weight-bold">
                            <i class="fas fa-play mr-1"></i> Start Camera
                        </button>
                        <button type="button" id="btn-stop-camera" class="btn btn-sm btn-secondary d-none">
                            <i class="fas fa-stop mr-1"></i> Stop
                        </button>
                    </div>
                </div>
                <div id="camera-error-alert" class="alert alert-danger d-none py-2 mb-2 small" role="alert"></div>
                <div id="qr-reader" style="width: 100%; border-radius: 6px; overflow: hidden;"></div>

                <hr>

                <div class="form-group mb-0">
                    <label for="qr-file-input" class="font-weight-bold text-dark">
                        <i class="fas fa-upload mr-1 text-primary"></i> Upload QR Code Image
                    </label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="qr-file-input" accept="image/*">
                        <label class="custom-file-label" for="qr-file-input">Choose QR image...</label>
                    </div>
                    <small class="form-text text-muted">
                        Upload a screenshot or photo of a QR code to view its equipment details.
                    </small>
                </div>
            </div>
        </div>

        <!-- Recently Updated Equipment -->
        <div class="card gov-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-history mr-2 text-primary"></i>Recently Updated Equipment
                </h3>
                <small class="text-muted">Click row to inspect</small>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recentScans as $recent)
                    <li class="list-group-item d-flex justify-content-between align-items-center gov-recent-item js-quick-lookup"
                        data-barcode="{{ $recent->barcode }}">
                        <div>
                            <span class="gov-asset-tag mr-1">{{ $recent->barcode }}</span>
                            <strong class="text-dark">{{ $recent->name }}</strong><br>
                            <small class="text-muted">
                                <i class="fas fa-user-tie mr-1"></i>{{ $recent->employee ? $recent->employee->name : 'Unassigned' }}
                            </small>
                        </div>
                        <span class="badge {{ $recent->is_broken ? 'badge-danger' : 'badge-success' }} px-2 py-1">
                            {{ $recent->is_broken ? 'Broken' : 'Working' }}
                        </span>
                    </li>
                    @empty
                    <li class="list-group-item text-muted text-center py-4">No equipment recorded yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Right: Scan Result / Register or Update Form -->
    <div class="col-lg-7">
        <div id="scan-placeholder" class="card gov-card">
            <div class="card-body text-center py-5 px-4">
                <div class="gov-scan-placeholder-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <h4 class="font-weight-bold text-dark mb-2">Ready to Verify Municipal Asset</h4>
                <p class="text-muted mx-auto mb-0" style="max-width: 460px;">
                    Scan a municipal property QR code, upload a QR image, or select a recent item on the left to inspect details, reassign its custodian, or update its Working / Broken status.
                </p>
            </div>
        </div>

        <!-- Existing Equipment Update Card -->
        <div id="existing-equipment-card" class="card gov-card d-none" style="border-top: 4px solid #15803d;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-check-circle mr-2 text-success"></i>Equipment Record Found
                </h3>
                <span class="gov-asset-tag" id="existing-barcode-badge"></span>
            </div>
            <form id="existing-equipment-form" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="barcode" id="existing-barcode">
                <div class="card-body">
                    <div class="gov-detail-summary">
                        <h5 class="font-weight-bold text-dark mb-1" id="detail-name"></h5>
                        <p class="mb-1 small text-muted">
                            <strong>QR Code:</strong> <code id="detail-barcode"></code> &nbsp;|&nbsp;
                            <strong>Category:</strong> <span id="detail-category"></span> &nbsp;|&nbsp;
                            <strong>Serial #:</strong> <span id="detail-serial"></span>
                        </p>
                        <p class="mb-0 small text-muted">
                            <strong>Assigned To:</strong> <span id="detail-employee"></span> &nbsp;|&nbsp;
                            <strong>Status:</strong> <span id="detail-status-badge" class="badge"></span>
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Equipment Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="existing-name" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="category" id="existing-category" class="form-control" required>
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
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Accountable Officer / Employee</label>
                            <select name="employee_id" id="existing-employee-id" class="form-control">
                                <option value="">-- Unassigned / Property Pool --</option>
                                @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->name }} ({{ $emp->department }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Serial Number</label>
                            <input type="text" name="serial_number" id="existing-serial" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="d-block">Serviceability Status (Working / Broken)</label>
                        <div class="status-slider-wrap">
                            <label class="status-switch">
                                <input type="checkbox" name="is_broken" value="1" id="existing-is-broken">
                                <span class="status-slider"></span>
                            </label>
                            <span class="badge status-badge-label badge-success" id="existing-status-label">Working</span>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Remarks / Notes</label>
                        <textarea name="notes" id="existing-notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-gov-primary font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Update Equipment Record
                    </button>
                </div>
            </form>
        </div>

        <!-- New Equipment Registration Card -->
        <div id="new-equipment-card" class="card gov-card d-none" style="border-top: 4px solid #d97706;">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-plus-circle mr-2 text-warning"></i>Register New Municipal Equipment
                </h3>
            </div>
            <form action="{{ route('equipment.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="alert alert-danger mb-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>Not Found in Database:</strong>
                        The scanned QR / barcode (<code id="not-found-code" class="text-white font-weight-bold"></code>) is not registered in our equipment database.
                        If this is a new municipal asset, register it in
                        <a href="{{ route('equipment.index', ['register' => 1]) }}" class="text-white font-weight-bold" style="text-decoration: underline;">
                            Equipment Inventory
                        </a>.
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Scanned QR Code</label>
                            <input type="text" name="barcode" id="new-barcode" class="form-control" required readonly>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Equipment Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Lenovo ThinkPad T14" required>
                        </div>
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
                            <label>Accountable Officer / Employee</label>
                            <select name="employee_id" class="form-control">
                                <option value="">-- Unassigned / Property Pool --</option>
                                @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->name }} ({{ $emp->department }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Serial Number</label>
                            <input type="text" name="serial_number" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="d-block">Serviceability Status (Working / Broken)</label>
                            <div class="status-slider-wrap mt-1">
                                <label class="status-switch">
                                    <input type="checkbox" name="is_broken" value="1" id="new-is-broken">
                                    <span class="status-slider"></span>
                                </label>
                                <span class="badge status-badge-label badge-success" id="new-status-label">Working</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Remarks / Notes</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Optional condition or assignment notes"></textarea>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-warning font-weight-bold text-dark">
                        <i class="fas fa-plus mr-1"></i> Register &amp; Assign Equipment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    (function() {
        var $barcodeInput = $('#barcode-input');
        var html5QrCode = null;

        function syncFormSlider($checkbox, $label) {
            if ($checkbox.is(':checked')) {
                $label.removeClass('badge-success').addClass('badge-danger').text('Broken');
            } else {
                $label.removeClass('badge-danger').addClass('badge-success').text('Working');
            }
        }

        $('#existing-is-broken').on('change', function() {
            syncFormSlider($(this), $('#existing-status-label'));
        });

        $('#new-is-broken').on('change', function() {
            syncFormSlider($(this), $('#new-status-label'));
        });

        function lookupBarcode(code) {
            code = $.trim(code);
            if (!code) return;

            $.get("{{ route('equipment.lookup') }}", {
                barcode: code
            }, function(res) {
                $('#scan-placeholder').addClass('d-none');

                if (res.found) {
                    var eq = res.equipment;
                    $('#new-equipment-card').addClass('d-none');
                    $('#existing-equipment-card').removeClass('d-none');

                    $('#existing-equipment-form').attr('action', '/equipment/' + eq.id);
                    $('#existing-barcode-badge').text(eq.barcode);
                    $('#existing-barcode').val(eq.barcode);
                    $('#existing-name').val(eq.name);
                    $('#existing-category').val(eq.category);
                    $('#existing-employee-id').val(eq.employee_id || '');
                    $('#existing-serial').val(eq.serial_number || '');
                    $('#existing-notes').val(eq.notes || '');
                    $('#existing-is-broken').prop('checked', !!eq.is_broken);
                    syncFormSlider($('#existing-is-broken'), $('#existing-status-label'));

                    // Populate Equipment Details summary
                    $('#detail-name').text(eq.name);
                    $('#detail-barcode').text(eq.barcode);
                    $('#detail-category').text(eq.category);
                    $('#detail-serial').text(eq.serial_number || 'N/A');
                    $('#detail-employee').text(eq.employee ? (eq.employee.name + ' (' + eq.employee.department + ')') : 'Unassigned');
                    if (eq.is_broken) {
                        $('#detail-status-badge').removeClass('badge-success').addClass('badge-danger').text('Broken');
                    } else {
                        $('#detail-status-badge').removeClass('badge-danger').addClass('badge-success').text('Working');
                    }
                } else {
                    $('#existing-equipment-card').addClass('d-none');
                    $('#new-equipment-card').removeClass('d-none');
                    $('#not-found-code').text(res.barcode);
                    $('#new-barcode').val(res.barcode);
                    $('#new-is-broken').prop('checked', false);
                    syncFormSlider($('#new-is-broken'), $('#new-status-label'));
                }
            });
        }

        $('#btn-lookup').on('click', function() {
            lookupBarcode($barcodeInput.val());
        });

        $(document).on('click', '.js-quick-lookup', function() {
            var code = $(this).data('barcode');
            $barcodeInput.val(code);
            lookupBarcode(code);
        });

        $barcodeInput.on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                lookupBarcode($barcodeInput.val());
            }
        });

        function showCameraError(err) {
            var msg = String(err || 'Unknown camera error');
            var help = '';
            if (msg.indexOf('NotAllowedError') !== -1 || msg.indexOf('Permission') !== -1) {
                help = ' Please allow Camera access in your browser address bar and Windows Privacy settings, or use "Upload QR Code Image" below.';
            }
            $('#camera-error-alert')
                .html('<strong>Unable to start camera:</strong> ' + $('<div>').text(msg).html() + help)
                .removeClass('d-none');
            $('#btn-start-camera').removeClass('d-none');
            $('#btn-stop-camera').addClass('d-none');
        }

        $('#btn-start-camera').on('click', function() {
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("qr-reader");
            }
            $('#camera-error-alert').addClass('d-none').empty();
            $('#btn-start-camera').addClass('d-none');
            $('#btn-stop-camera').removeClass('d-none');

            var scanConfig = {
                fps: 10,
                aspectRatio: 1.0,
                qrbox: {
                    width: 220,
                    height: 220
                }
            };
            var onSuccess = function(decodedText) {
                $barcodeInput.val(decodedText);
                lookupBarcode(decodedText);
            };

            html5QrCode.start({ facingMode: "environment" }, scanConfig, onSuccess)
                .catch(function(err) {
                    Html5Qrcode.getCameras().then(function(cameras) {
                        if (cameras && cameras.length > 0) {
                            return html5QrCode.start(cameras[0].id, scanConfig, onSuccess);
                        }
                        throw err;
                    }).catch(showCameraError);
                });
        });

        $('#btn-stop-camera').on('click', function() {
            if (html5QrCode) {
                html5QrCode.stop().then(function() {
                    $('#btn-start-camera').removeClass('d-none');
                    $('#btn-stop-camera').addClass('d-none');
                });
            }
        });

        $('#qr-file-input').on('change', function(e) {
            var file = e.target.files[0];
            if (!file) return;

            $(this).next('.custom-file-label').text(file.name);

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("qr-reader");
            }

            html5QrCode.scanFile(file, false)
                .then(function(decodedText) {
                    $barcodeInput.val(decodedText);
                    lookupBarcode(decodedText);
                })
                .catch(function(err) {
                    alert("Could not read a QR code from this image. Please try a clearer image.");
                });
        });
    })();
</script>
@endpush