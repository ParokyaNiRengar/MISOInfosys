<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $equipment->name }} | Municipal Property Tag</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Source Sans Pro', sans-serif;
            min-height: 100vh;
            padding: 1rem 0.75rem 2rem;
        }
        .tag-shell {
            max-width: 520px;
            margin: 0 auto;
        }
        .tag-banner {
            background: linear-gradient(135deg, #071f4a 0%, #0b2e6b 65%, #14539a 100%);
            color: #ffffff;
            border-radius: 10px 10px 0 0;
            border-bottom: 4px solid #d97706;
            padding: 1rem 1.25rem;
        }
        .tag-seal {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid rgba(245, 158, 11, 0.9);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .tag-seal img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .tag-card {
            border-radius: 0 0 10px 10px;
            border: 1px solid #e2e8f0;
            border-top: none;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
            background: #ffffff;
        }
        .tag-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.85rem;
            font-weight: 700;
            color: #0b2e6b;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            display: inline-block;
        }
        .info-row {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 0.15rem;
        }
        .info-value {
            font-size: 0.98rem;
            color: #0f172a;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="tag-shell">
    <div class="tag-banner">
        <div class="d-flex align-items-center">
            <div class="tag-seal mr-3">
                <img src="{{ asset('images/santa-cruz-seal.jpg') }}" alt="Municipality Seal" onerror="this.style.display='none'">
            </div>
            <div>
                <div style="font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase; color: #cbd5e1; font-weight: 600;">
                    Municipality of Santa Cruz, Laguna &bull; MISO
                </div>
                <div style="font-size: 1.05rem; font-weight: 700;">
                    Official Property Asset Tag
                </div>
            </div>
        </div>
    </div>

    <div class="tag-card p-3 p-sm-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start mb-3" style="gap: 8px;">
            <div>
                <span class="tag-code mb-2">{{ $equipment->barcode }}</span>
                <h1 class="h4 font-weight-bold text-dark mb-1">{{ $equipment->name }}</h1>
                <div class="text-muted small">
                    <i class="fas fa-tag mr-1"></i> {{ $equipment->category }}
                </div>
            </div>
            <div>
                @if($equipment->is_broken)
                    <span class="badge badge-danger px-3 py-2" style="font-size: 0.85rem;">
                        <i class="fas fa-tools mr-1"></i> For Repair / Broken
                    </span>
                @else
                    <span class="badge badge-success px-3 py-2" style="font-size: 0.85rem;">
                        <i class="fas fa-check-circle mr-1"></i> Serviceable / Working
                    </span>
                @endif
            </div>
        </div>

        <hr class="my-2">

        <div class="info-row">
            <div class="info-label">Accountable Officer / Assigned To</div>
            @if($equipment->employee)
                <div class="info-value">{{ $equipment->employee->name }}</div>
                <div class="small text-muted">
                    <i class="fas fa-id-badge mr-1"></i> {{ $equipment->employee->employee_code }}
                    &middot; {{ $equipment->employee->department }}
                    @if($equipment->employee->position)
                        &middot; {{ $equipment->employee->position }}
                    @endif
                </div>
            @else
                <div class="info-value text-muted">Unassigned / Property Pool</div>
            @endif
        </div>

        <div class="info-row">
            <div class="info-label">Serial Number</div>
            <div class="info-value text-monospace">{{ $equipment->serial_number ?: 'N/A' }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">Date Acquired</div>
            <div class="info-value">
                {{ $equipment->acquired_at ? $equipment->acquired_at->format('F d, Y') : 'N/A' }}
            </div>
        </div>

        @if($equipment->notes)
            <div class="info-row">
                <div class="info-label">Remarks / Notes</div>
                <div class="info-value font-weight-normal">{{ $equipment->notes }}</div>
            </div>
        @endif

        <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center text-muted small">
            <span><i class="fas fa-lock mr-1"></i> Read-Only Property View</span>
            <span>Updated {{ $equipment->updated_at ? $equipment->updated_at->format('M d, Y') : '-' }}</span>
        </div>
    </div>
</div>
</body>
</html>
