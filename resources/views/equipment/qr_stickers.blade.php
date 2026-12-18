<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Printable QR Asset Stickers | MISO Property Registry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        body {
            background: #f1f5f9;
            padding: 1rem;
        }
        .sticker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 14px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .sticker-card {
            background: #ffffff;
            border: 1.5px solid #0b2e6b;
            border-radius: 6px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sticker-qr {
            flex-shrink: 0;
            padding: 4px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 4px;
        }
        .sticker-meta {
            min-width: 0;
            flex: 1;
        }
        .sticker-org {
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0b2e6b;
            border-bottom: 1.5px solid #d97706;
            padding-bottom: 2px;
            margin-bottom: 4px;
        }
        .sticker-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 3px;
            word-break: break-word;
        }
        .sticker-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.74rem;
            font-weight: 700;
            color: #1e293b;
        }
        .sticker-sub {
            font-size: 0.68rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .sticker-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                max-width: 100%;
            }
            .sticker-card {
                border: 1px solid #000000;
            }
        }
    </style>
</head>
<body>
<div class="no-print mb-3 d-flex justify-content-between align-items-center" style="max-width: 1100px; margin: 0 auto;">
    <div>
        <h4 class="mb-0 font-weight-bold text-dark">Printable QR Asset Stickers</h4>
        <small class="text-muted">{{ $equipment->count() }} sticker(s) ready &mdash; scanning opens the mobile read-only property tag.</small>
    </div>
    <div>
        <a href="{{ route('equipment.index') }}" class="btn btn-sm btn-outline-secondary mr-1">
            <i class="fas fa-arrow-left mr-1"></i> Back to Inventory
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-primary">
            <i class="fas fa-print mr-1"></i> Print Stickers
        </button>
    </div>
</div>

@if($equipment->isEmpty())
    <div class="alert alert-warning text-center" style="max-width: 600px; margin: 2rem auto;">
        No equipment records found to print.
    </div>
@else
    <div class="sticker-grid">
        @foreach($equipment as $item)
            <div class="sticker-card">
                <div class="sticker-qr js-sticker-qr" data-url="{{ route('equipment.tag', $item->barcode) }}"></div>
                <div class="sticker-meta">
                    <div class="sticker-org">MISO Property Tag</div>
                    <div class="sticker-name">{{ $item->name }}</div>
                    <div class="sticker-code">{{ $item->barcode }}</div>
                    <div class="sticker-sub">{{ $item->category }}{{ $item->serial_number ? ' • SN: ' . $item->serial_number : '' }}</div>
                    <div class="sticker-sub">{{ $item->employee ? $item->employee->department : 'Unassigned' }}</div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.querySelectorAll('.js-sticker-qr').forEach(function (el) {
        new QRCode(el, {
            text: el.getAttribute('data-url'),
            width: 84,
            height: 84,
            correctLevel: QRCode.CorrectLevel.M
        });
    });
</script>
</body>
</html>
