@extends('layouts.adminlte')

@section('title', 'Scan QR Code')
@section('page-title', 'Scan QR Code')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('equipment.index') }}">Equipment</a></li>
    <li class="breadcrumb-item active">Scan</li>
@endsection

@section('content')
<div class="row">
    <!-- Left: Scanner Input + Camera -->
    <div class="col-lg-5">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-qrcode mr-1"></i> QR Code Scanner</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="barcode-input">Enter or Scan QR Code</label>
                    <div class="input-group">
                        <input type="text"
                               id="barcode-input"
                               class="form-control form-control-lg"
                               placeholder="e.g. MUN-2026-0001"
                               autofocus>
                        <div class="input-group-append">
                            <button type="button" id="btn-lookup" class="btn btn-primary">
                                <i class="fas fa-search"></i> Lookup
                            </button>
                        </div>
                    </div>
                    <small class="form-text text-muted">
                        Scan with camera below or type/paste a QR code and press Enter.
                    </small>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong><i class="fas fa-camera mr-1"></i> Camera Scanner</strong>
                    <div>
                        <button type="button" id="btn-start-camera" class="btn btn-sm btn-success">
                            <i class="fas fa-play mr-1"></i> Start Camera
                        </button>
                        <button type="button" id="btn-stop-camera" class="btn btn-sm btn-secondary d-none">
                            <i class="fas fa-stop mr-1"></i> Stop
                        </button>
                    </div>
                </div>
                <div id="qr-reader" style="width: 100%; border-radius: 6px; overflow: hidden;"></div>

                <hr>

                <div class="form-group mb-0">
                    <label for="qr-file-input"><i class="fas fa-upload mr-1"></i> Upload QR Code Image</label>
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

        <!-- Recent Scans -->
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-1"></i> Recently Updated Equipment</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recentScans as $recent)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <code>{{ $recent->barcode }}</code> — <strong>{{ $recent->name }}</strong><br>
                            <small class="text-muted">{{ $recent->employee ? $recent->employee->name : 'Unassigned' }}</small>
                        </div>
                        <span class="badge {{ $recent->is_broken ? 'badge-danger' : 'badge-success' }}">
                            {{ $recent->is_broken ? 'Broken' : 'Working' }}
                        </span>
                    </li>
                    @empty
                    <li class="list-group-item text-muted text-center">No equipment yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Right: Scan Result / Register or Update Form -->
    <div class="col-lg-7">
        <div id="scan-placeholder" class="card card-outline card-info">
            <div class="card-body text-center py-5 text-muted">
                <i class="fas fa-qrcode fa-4x mb-3 text-info"></i>
                <h4>Ready to Scan</h4>
                <p class="mb-0">Scan a municipal property QR code on the left to view equipment details, update its employee assignment, or toggle its Working/Broken status.</p>
            </div>
        </div>

        <!-- Existing Equipment Update Card -->
        <div id="existing-equipment-card" class="card card-success card-outline d-none">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-check-circle mr-1"></i> Equipment Found</h3>
                <div class="card-tools">
                    <span class="badge badge-info" id="existing-barcode-badge"></span>
                </div>
            </div>
            <form id="existing-equipment-form" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="barcode" id="existing-barcode">
                <div class="card-body">
                    <div class="callout callout-info mb-3">
                        <h5 class="mb-1" id="detail-name"></h5>
                        <p class="mb-1">
                            <strong>QR Code:</strong> <code id="detail-barcode"></code> &nbsp;|&nbsp;
                            <strong>Category:</strong> <span id="detail-category"></span> &nbsp;|&nbsp;
                            <strong>Serial #:</strong> <span id="detail-serial"></span>
                        </p>
                        <p class="mb-0">
                            <strong>Assigned To:</strong> <span id="detail-employee"></span> &nbsp;|&nbsp;
                            <strong>Status:</strong> <span id="detail-status-badge" class="badge"></span>
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Equipment Name</label>
                            <input type="text" name="name" id="existing-name" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Category</label>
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
                            <label>Assign to Employee</label>
                            <select name="employee_id" id="existing-employee-id" class="form-control">
                                <option value="">-- Unassigned --</option>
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
                        <label class="d-block">Equipment Condition (Working / Broken Slider)</label>
                        <div class="status-slider-wrap">
                            <label class="status-switch">
                                <input type="checkbox" name="is_broken" value="1" id="existing-is-broken">
                                <span class="status-slider"></span>
                            </label>
                            <span class="badge status-badge-label badge-success" id="existing-status-label">Working</span>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Notes</label>
                        <textarea name="notes" id="existing-notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Update Equipment
                    </button>
                </div>
            </form>
        </div>

        <!-- New Equipment Registration Card -->
        <div id="new-equipment-card" class="card card-warning card-outline d-none">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Register New Municipal Equipment</h3>
            </div>
            <form action="{{ route('equipment.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="callout callout-info mb-3">
                        <h5 class="mb-1" id="detail-name"></h5>
                        <p class="mb-1">
                            <strong>QR Code:</strong> <code id="detail-barcode"></code> &nbsp;|&nbsp;
                            <strong>Category:</strong> <span id="detail-category"></span> &nbsp;|&nbsp;
                            <strong>Serial #:</strong> <span id="detail-serial"></span>
                        </p>
                        <p class="mb-0">
                            <strong>Assigned To:</strong> <span id="detail-employee"></span> &nbsp;|&nbsp;
                            <strong>Status:</strong> <span id="detail-status-badge" class="badge"></span>
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Scanned QR Code</label>
                            <input type="text" name="barcode" id="new-barcode" class="form-control" required readonly>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Equipment Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Lenovo ThinkPad T14" required>
                        </div>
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
                            <label>Assign to Employee</label>
                            <select name="employee_id" class="form-control">
                                <option value="">-- Unassigned --</option>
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
                            <label class="d-block">Equipment Condition (Working / Broken Slider)</label>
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
                        <label>Notes</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Optional condition or assignment notes"></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-plus mr-1"></i> Register & Assign Equipment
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
(function () {
    var $barcodeInput = $('#barcode-input');
    var html5QrCode = null;

    function syncFormSlider($checkbox, $label) {
        if ($checkbox.is(':checked')) {
            $label.removeClass('badge-success').addClass('badge-danger').text('Broken');
        } else {
            $label.removeClass('badge-danger').addClass('badge-success').text('Working');
        }
    }

    $('#existing-is-broken').on('change', function () {
        syncFormSlider($(this), $('#existing-status-label'));
    });

    $('#new-is-broken').on('change', function () {
        syncFormSlider($(this), $('#new-status-label'));
    });

    function lookupBarcode(code) {
        code = $.trim(code);
        if (!code) return;

        $.get("{{ route('equipment.lookup') }}", { barcode: code }, function (res) {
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
                $('#new-barcode').val(res.barcode);
                $('#new-is-broken').prop('checked', false);
                syncFormSlider($('#new-is-broken'), $('#new-status-label'));
            }
        });
    }

    $('#btn-lookup').on('click', function () {
        lookupBarcode($barcodeInput.val());
    });

    $barcodeInput.on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            lookupBarcode($barcodeInput.val());
        }
    });

    $('#btn-start-camera').on('click', function () {
        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("qr-reader");
        }
        $('#btn-start-camera').addClass('d-none');
        $('#btn-stop-camera').removeClass('d-none');

        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 240, height: 160 } },
            function (decodedText) {
                $barcodeInput.val(decodedText);
                lookupBarcode(decodedText);
            }
        ).catch(function (err) {
            alert("Unable to start camera: " + err);
            $('#btn-start-camera').removeClass('d-none');
            $('#btn-stop-camera').addClass('d-none');
        });
    });

    $('#btn-stop-camera').on('click', function () {
        if (html5QrCode) {
            html5QrCode.stop().then(function () {
                $('#btn-start-camera').removeClass('d-none');
                $('#btn-stop-camera').addClass('d-none');
            });
        }
    });

    $('#qr-file-input').on('change', function (e) {
        var file = e.target.files[0];
        if (!file) return;

        $(this).next('.custom-file-label').text(file.name);

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("qr-reader");
        }

        html5QrCode.scanFile(file, false)
            .then(function (decodedText) {
                $barcodeInput.val(decodedText);
                lookupBarcode(decodedText);
            })
            .catch(function (err) {
                alert("Could not read a QR code from this image. Please try a clearer image.");
            });
    });
})();
</script>
@endpush

