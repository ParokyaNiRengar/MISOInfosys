<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Municipality of Santa Cruz, Laguna | Municipal Property Management System</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        :root {
            --gov-navy: #0b2e6b;
            --gov-navy-dark: #071f4a;
            --gov-blue: #14539a;
            --gov-gold: #d97706;
            --gov-gold-light: #fbbf24;
            --gov-slate-900: #0f172a;
            --gov-slate-700: #334155;
            --gov-slate-500: #64748b;
            --gov-slate-200: #e2e8f0;
            --gov-bg: #f8fafc;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--gov-bg);
            color: var(--gov-slate-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Official Republic Top Strip */
        .gov-top-strip {
            background-color: var(--gov-navy-dark);
            color: #cbd5e1;
            font-size: 0.76rem;
            letter-spacing: 0.05em;
            padding: 0.42rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Glassmorphic Sticky Navbar */
        .gov-navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 3px solid var(--gov-gold);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
        }

        .gov-brand-seal {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid var(--gov-gold);
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .gov-brand-seal img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .gov-brand-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--gov-navy);
            line-height: 1.15;
        }

        .gov-brand-sub {
            font-size: 0.75rem;
            color: var(--gov-slate-500);
        }

        .btn-gov-primary {
            background-color: var(--gov-navy);
            border-color: var(--gov-navy);
            color: #ffffff;
            font-weight: 600;
        }

        .btn-gov-primary:hover,
        .btn-gov-primary:focus {
            background-color: var(--gov-navy-dark);
            border-color: var(--gov-navy-dark);
            color: #ffffff;
        }

        /* Executive Split Hero */
        .gov-hero {
            background:
                radial-gradient(circle at 85% 20%, rgba(251, 191, 36, 0.14) 0%, rgba(251, 191, 36, 0) 40%),
                radial-gradient(circle at 10% 80%, rgba(59, 130, 246, 0.22) 0%, rgba(59, 130, 246, 0) 45%),
                linear-gradient(135deg, var(--gov-navy-dark) 0%, var(--gov-navy) 55%, var(--gov-blue) 100%);
            color: #ffffff;
            padding: 3.75rem 0 5rem;
            position: relative;
            overflow: hidden;
        }

        .gov-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            color: #f8fafc;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.38rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 1.15rem;
        }

        .gov-hero h1 {
            font-size: 2.35rem;
            font-weight: 700;
            line-height: 1.18;
            margin-bottom: 1rem;
            letter-spacing: -0.01em;
        }

        .gov-hero p.lead {
            color: #dbeafe;
            font-size: 1.08rem;
            line-height: 1.6;
            margin-bottom: 1.75rem;
        }

        /* Frosted Glass Showcase Card for Official Santa Cruz Banner */
        .gov-banner-glass-frame {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.32);
            border-radius: 14px;
            padding: 0.75rem;
            box-shadow: 0 20px 45px rgba(7, 31, 74, 0.38);
        }

        .gov-banner-img-wrap {
            border-radius: 9px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        .gov-banner-img-wrap img {
            width: 100%;
            height: auto;
            display: block;
        }

        .gov-banner-caption {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 0.35rem 0.15rem;
            font-size: 0.8rem;
            color: #e2e8f0;
        }

        /* Overlapping Glass Stat Cards */
        .gov-stats-strip {
            margin-top: -2.6rem;
            position: relative;
            z-index: 3;
        }

        .gov-stat-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-top: 4px solid var(--gov-navy);
            border-radius: 10px;
            padding: 1.2rem 1.35rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            transition: transform 0.15s ease;
        }

        .gov-stat-card:hover {
            transform: translateY(-2px);
        }

        .gov-stat-card.stat-success { border-top-color: #15803d; }
        .gov-stat-card.stat-gold { border-top-color: var(--gov-gold); }

        .gov-stat-label {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--gov-slate-500);
            margin-bottom: 0.2rem;
        }

        .gov-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gov-slate-900);
            font-variant-numeric: tabular-nums;
            line-height: 1.15;
        }

        .gov-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .stat-navy-icon { background: #eff6ff; color: var(--gov-navy); }
        .stat-success-icon { background: #dcfce7; color: #15803d; }
        .stat-gold-icon { background: #fef3c7; color: #b45309; }

        .gov-stat-sub {
            font-size: 0.78rem;
            color: var(--gov-slate-500);
            margin-top: 0.25rem;
        }

        /* Portal Modules */
        .gov-section-kicker {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gov-blue);
            margin-bottom: 0.25rem;
        }

        .gov-section-title {
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--gov-slate-900);
        }

        .gov-module-card {
            background: #ffffff;
            border: 1px solid var(--gov-slate-200);
            border-top: 3px solid var(--gov-navy);
            border-radius: 10px;
            padding: 1.35rem 1.4rem 1.15rem;
            height: 100%;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none !important;
            color: inherit;
        }

        .gov-module-card.mod-blue { border-top-color: var(--gov-blue); }
        .gov-module-card.mod-gold { border-top-color: var(--gov-gold); }
        .gov-module-card.mod-emerald { border-top-color: #15803d; }

        .gov-module-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(11, 46, 107, 0.1);
            border-color: #bfdbfe;
            color: inherit;
        }

        .gov-module-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .gov-module-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #eff6ff;
            color: var(--gov-navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .mod-blue .gov-module-icon { background: #e0f2fe; color: #0369a1; }
        .mod-gold .gov-module-icon { background: #fef3c7; color: #b45309; }
        .mod-emerald .gov-module-icon { background: #dcfce7; color: #15803d; }

        .gov-module-tag {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--gov-slate-500);
            background: #f1f5f9;
            padding: 0.22rem 0.55rem;
            border-radius: 4px;
        }

        .gov-module-card h5 {
            font-weight: 700;
            font-size: 1.08rem;
            color: var(--gov-slate-900);
            margin-bottom: 0.45rem;
        }

        .gov-module-card p {
            font-size: 0.88rem;
            color: var(--gov-slate-500);
            line-height: 1.5;
            margin-bottom: 1.15rem;
        }

        .gov-module-footer {
            padding-top: 0.8rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--gov-navy);
        }

        .gov-module-arrow {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #eff6ff;
            color: var(--gov-navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            transition: transform 0.18s ease, background-color 0.18s ease, color 0.18s ease;
        }

        .gov-module-card:hover .gov-module-arrow {
            transform: translateX(3px);
            background: var(--gov-navy);
            color: #ffffff;
        }

        /* Official Footer */
        .gov-footer {
            margin-top: auto;
            background-color: var(--gov-navy-dark);
            color: #cbd5e1;
            border-top: 3px solid var(--gov-gold);
            padding: 1.5rem 0;
            font-size: 0.85rem;
        }

        @media (max-width: 991.98px) {
            .gov-hero {
                padding: 2.75rem 0 4.25rem;
            }
            .gov-hero h1 {
                font-size: 1.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Official Top Strip -->
    <div class="gov-top-strip">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center">
            <span><i class="fas fa-landmark mr-1 text-warning"></i> REPUBLIC OF THE PHILIPPINES &bull; PROVINCE OF LAGUNA</span>
            <span class="mt-1 mt-sm-0">Municipality of Santa Cruz &bull; Municipal Information Systems Office (MISO)</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-light gov-navbar sticky-top py-2">
        <div class="container d-flex justify-content-between align-items-center flex-nowrap">
            <a class="navbar-brand d-flex align-items-center mr-2 mb-0" href="{{ route('landing') }}" style="min-width: 0;">
                <span class="gov-brand-seal mr-2">
                    <img src="{{ asset('images/santa-cruz-seal.jpg') }}" alt="Municipality of Santa Cruz Seal">
                </span>
                <div class="text-truncate">
                    <div class="gov-brand-title text-truncate">Municipality of Santa Cruz</div>
                    <div class="gov-brand-sub d-none d-sm-block">Municipal Property Management Portal</div>
                </div>
            </a>

            <div class="d-flex align-items-center flex-shrink-0" style="gap: 10px;">
                <span class="d-none d-md-inline-flex align-items-center text-muted small border rounded px-2 py-1 bg-light">
                    <i class="far fa-calendar-alt text-primary mr-1"></i>
                    {{ now()->format('M d, Y') }}
                </span>
                <a class="btn btn-sm btn-gov-primary px-3 py-2" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt mr-1"></i>
                    <span class="d-none d-sm-inline">Open Dashboard</span>
                    <span class="d-inline d-sm-none">Dashboard</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Executive Split Hero -->
    <header class="gov-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0 pr-lg-4">
                    <div class="gov-hero-badge">
                        <i class="fas fa-shield-alt text-warning"></i>
                        Official LGU Asset Portal
                    </div>
                    <h1>Municipal Property &amp; Equipment Management System</h1>
                    <p class="lead">
                        Centralized equipment registry, QR/barcode verification, and employee accountability portal for the Municipality of Santa Cruz, Laguna.
                    </p>
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <a href="{{ route('dashboard') }}" class="btn btn-warning btn-lg font-weight-bold text-dark px-4 shadow-sm">
                            <i class="fas fa-tachometer-alt mr-2"></i> Open Executive Dashboard
                        </a>
                        <a href="{{ route('equipment.scan') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-qrcode mr-2"></i> Scan QR / Barcode
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="gov-banner-glass-frame">
                        <div class="gov-banner-img-wrap">
                            <img src="{{ asset('images/santa-cruz-banner.jpg') }}" alt="Municipality of Santa Cruz, Laguna Official Banner">
                        </div>
                        <div class="gov-banner-caption">
                            <span><i class="fas fa-map-marker-alt text-warning mr-1"></i> Santa Cruz, Laguna</span>
                            <span><i class="fas fa-check-circle text-success mr-1"></i> MISO Property Registry</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Live Quick Stats -->
    @php
        $landingRate = $totalEquipment > 0 ? round(($workingCount / $totalEquipment) * 100) : 0;
    @endphp
    <section class="gov-stats-strip">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="gov-stat-card d-flex justify-content-between align-items-center">
                        <div>
                            <div class="gov-stat-label">Registered Equipment</div>
                            <div class="gov-stat-value">{{ number_format($totalEquipment) }}</div>
                            <div class="gov-stat-sub">Total municipal property items</div>
                        </div>
                        <div class="gov-stat-icon stat-navy-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="gov-stat-card stat-success d-flex justify-content-between align-items-center">
                        <div>
                            <div class="gov-stat-label">Serviceable Assets</div>
                            <div class="gov-stat-value">{{ number_format($workingCount) }}</div>
                            <div class="gov-stat-sub"><strong class="text-success">{{ $landingRate }}%</strong> operational readiness</div>
                        </div>
                        <div class="gov-stat-icon stat-success-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gov-stat-card stat-gold d-flex justify-content-between align-items-center">
                        <div>
                            <div class="gov-stat-label">Accountable Personnel</div>
                            <div class="gov-stat-value">{{ number_format($employeeCount) }}</div>
                            <div class="gov-stat-sub">Registered custodians &amp; staff</div>
                        </div>
                        <div class="gov-stat-icon stat-gold-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Modules -->
    <section id="modules" class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                <div>
                    <div class="gov-section-kicker">System Navigation</div>
                    <h2 class="gov-section-title mb-1">Portal Modules</h2>
                    <p class="text-muted mb-0">Select a module below to manage municipal property records, asset tagging, and personnel accountability.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="{{ route('dashboard') }}" class="gov-module-card">
                        <div>
                            <div class="gov-module-top">
                                <div class="gov-module-icon">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                                <span class="gov-module-tag">Module 01</span>
                            </div>
                            <h5>Executive Dashboard</h5>
                            <p>Monitor real-time serviceability rates, office/department breakdowns, and repair queues.</p>
                        </div>
                        <div class="gov-module-footer">
                            <span>Open Dashboard</span>
                            <span class="gov-module-arrow"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="{{ route('equipment.index') }}" class="gov-module-card mod-blue">
                        <div>
                            <div class="gov-module-top">
                                <div class="gov-module-icon">
                                    <i class="fas fa-boxes"></i>
                                </div>
                                <span class="gov-module-tag">Module 02</span>
                            </div>
                            <h5>Equipment Inventory</h5>
                            <p>Register municipal assets, generate QR tags, assign custodians, and update equipment records.</p>
                        </div>
                        <div class="gov-module-footer">
                            <span>View Inventory</span>
                            <span class="gov-module-arrow"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="{{ route('equipment.scan') }}" class="gov-module-card mod-gold">
                        <div>
                            <div class="gov-module-top">
                                <div class="gov-module-icon">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <span class="gov-module-tag">Module 03</span>
                            </div>
                            <h5>QR / Barcode Scanner</h5>
                            <p>Scan property tags using a camera or barcode scanner for instant lookup and status updates.</p>
                        </div>
                        <div class="gov-module-footer">
                            <span>Launch Scanner</span>
                            <span class="gov-module-arrow"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="{{ route('employees.index') }}" class="gov-module-card mod-emerald">
                        <div>
                            <div class="gov-module-top">
                                <div class="gov-module-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <span class="gov-module-tag">Module 04</span>
                            </div>
                            <h5>Employee Directory</h5>
                            <p>Manage municipal employees across offices and track equipment assigned to each custodian.</p>
                        </div>
                        <div class="gov-module-footer">
                            <span>View Directory</span>
                            <span class="gov-module-arrow"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Official Footer -->
    <footer class="gov-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div>
                <strong class="text-white">Municipality of Santa Cruz, Laguna</strong> &mdash; Municipal Property Management System
            </div>
            <div class="mt-2 mt-md-0 text-light">
                Municipal Information Systems Office (MISO) &bull; {{ date('Y') }}
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
