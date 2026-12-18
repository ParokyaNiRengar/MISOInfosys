<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Municipal Property Management</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        /* Working / Broken Toggle Slider */
        .status-slider-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .status-switch {
            position: relative;
            display: inline-block;
            width: 54px;
            height: 26px;
            margin-bottom: 0;
        }
        .status-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .status-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #28a745; /* Working = green */
            transition: .25s;
            border-radius: 26px;
        }
        .status-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: #fff;
            transition: .25s;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
            transform: translateX(28px); /* Working = right */
        }
        .status-switch input:checked + .status-slider {
            background-color: #dc3545; /* Broken = red */
        }
        .status-switch input:checked + .status-slider:before {
            transform: translateX(0); /* Broken = left */
        }
        .status-badge-label {
            min-width: 68px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }

        /* Civic Government Shell */
        .main-sidebar.scl-sidebar {
            background: linear-gradient(180deg, #071f4a 0%, #0b2e6b 100%) !important;
        }

        .scl-sidebar .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            background-color: rgba(7, 31, 74, 0.65);
        }

        .scl-brand-seal {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #f59e0b;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.6rem;
            flex-shrink: 0;
        }

        .scl-brand-seal img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .scl-sidebar .user-panel {
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .scl-sidebar .nav-header {
            color: #94a3b8;
            font-size: 0.68rem;
            letter-spacing: 0.08em;
            font-weight: 700;
            padding: 0.65rem 1rem 0.35rem;
        }

        .scl-sidebar .nav-pills .nav-link {
            color: #e2e8f0;
            border-radius: 6px;
            margin-bottom: 3px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .scl-sidebar .nav-pills .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .scl-sidebar .nav-pills .nav-link.active {
            background-color: #14539a !important;
            border-left: 3px solid #f59e0b;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(7, 31, 74, 0.35);
        }

        .main-header.navbar {
            border-bottom: 1px solid #e2e8f0;
        }

        .content-wrapper {
            background-color: #f4f6f9;
        }

        .main-footer {
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('landing') }}" class="nav-link"><i class="fas fa-home mr-1 text-muted"></i> Portal Home</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('equipment.scan') }}" class="nav-link font-weight-bold" style="color: #0b2e6b;">
                    <i class="fas fa-qrcode mr-1"></i> Scan QR Code
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('equipment.scan') }}" title="Quick Scan">
                    <i class="fas fa-barcode"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary scl-sidebar elevation-4">
        <a href="{{ route('landing') }}" class="brand-link d-flex align-items-center">
            <span class="scl-brand-seal">
                <img src="{{ asset('images/santa-cruz-seal.jpg') }}" alt="Municipality of Santa Cruz Seal">
            </span>
            <span class="brand-text font-weight-bold text-white" style="font-size: 1rem;">Municipal Property</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-2 d-flex align-items-center">
                <div class="image">
                    <span class="img-circle elevation-2 d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);">
                        <i class="fas fa-user-shield text-warning"></i>
                    </span>
                </div>
                <div class="info">
                    <a href="{{ route('dashboard') }}" class="d-block font-weight-semibold text-white">Property Custodian</a>
                    <small class="d-block" style="color:#cbd5e1;font-size:0.72rem;">MISO &bull; Santa Cruz, Laguna</small>
                </div>
            </div>

            <nav class="mt-1">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-header">PORTAL NAVIGATION</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('equipment.scan') }}" class="nav-link {{ request()->routeIs('equipment.scan') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-qrcode"></i>
                            <p>Scan QR Code</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('equipment.index') }}" class="nav-link {{ request()->routeIs('equipment.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-boxes"></i>
                            <p>Equipment Inventory</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Employees</p>
                        </a>
                    </li>
                    <li class="nav-header mt-2">PUBLIC PORTAL</li>
                    <li class="nav-item">
                        <a href="{{ route('landing') }}" class="nav-link">
                            <i class="nav-icon fas fa-external-link-alt"></i>
                            <p>Portal Landing Page</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="icon fas fa-check"></i> {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Municipal Property Management System</strong> &mdash; Municipality of Santa Cruz, Laguna
        <div class="float-right d-none d-sm-inline-block">
            <b>MISO</b> Asset Portal
        </div>
    </footer>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Global handler for Working / Broken slider
    $(document).on('change', '.js-status-slider', function () {
        var $checkbox = $(this);
        var url = $checkbox.data('url');
        var isBroken = $checkbox.is(':checked') ? 1 : 0;
        var $wrap = $checkbox.closest('.status-slider-wrap');
        var $badge = $wrap.find('.status-badge-label');

        $.ajax({
            url: url,
            type: 'PATCH',
            data: { is_broken: isBroken },
            success: function (res) {
                if (res.is_broken) {
                    $badge.removeClass('badge-success').addClass('badge-danger').text('Broken');
                } else {
                    $badge.removeClass('badge-danger').addClass('badge-success').text('Working');
                }
                if (window.location.pathname === '/dashboard' || window.location.pathname === '/' || window.location.pathname === '') {
                    window.location.reload();
                }
            },
            error: function () {
                $checkbox.prop('checked', !isBroken);
                alert('Failed to update equipment status. Please try again.');
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>

