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
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('equipment.scan') }}" class="nav-link text-primary font-weight-bold">
                    <i class="fas fa-qrcode mr-1"></i> Scan Barcode / QR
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
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-image img-circle elevation-3 bg-primary d-inline-flex align-items-center justify-content-center" style="width:33px;height:33px;">
                <i class="fas fa-landmark text-white"></i>
            </span>
            <span class="brand-text font-weight-light">Municipal Property</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <span class="img-circle elevation-2 bg-secondary d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                        <i class="fas fa-user-shield text-white"></i>
                    </span>
                </div>
                <div class="info">
                    <a href="#" class="d-block">Property Custodian</a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('equipment.scan') }}" class="nav-link {{ request()->routeIs('equipment.scan') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-qrcode"></i>
                            <p>Scan Barcode / QR</p>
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
        <strong>Municipal Property Management System</strong>
        <div class="float-right d-none d-sm-inline-block">
            <b>AdminLTE</b> 3.2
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
                if (window.location.pathname === '/' || window.location.pathname === '') {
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

