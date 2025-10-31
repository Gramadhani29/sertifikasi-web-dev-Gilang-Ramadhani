<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Toko Elektronik</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #E9ECEF;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #343A40 0%, #495057 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            padding: 0 20px;
            margin-bottom: 30px;
            font-size: 24px;
            border-bottom: 2px solid #6C757D;
            padding-bottom: 15px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin: 5px 0;
        }

        .sidebar ul li a {
            display: block;
            padding: 15px 20px;
            color: #F8F9FA;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: rgba(108, 117, 125, 0.3);
            border-left-color: #ADB5BD;
            padding-left: 25px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .header h1 {
            color: #212529;
            font-size: 28px;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Alert */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #E9ECEF;
            color: #212529;
            border-left: 4px solid #6C757D;
        }

        .alert-danger {
            background: #DEE2E6;
            color: #212529;
            border-left: 4px solid #495057;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-size: 14px;
        }

        .btn-primary {
            background: #495057;
            color: white;
        }

        .btn-primary:hover {
            background: #343A40;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 58, 64, 0.3);
        }

        .btn-success {
            background: #6C757D;
            color: white;
        }

        .btn-success:hover {
            background: #495057;
        }

        .btn-info {
            background: #3498db;
            color: white;
        }

        .btn-info:hover {
            background: #2980b9;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .btn-warning:hover {
            background: #e67e22;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background: #495057;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #DEE2E6;
        }

        table tr:hover {
            background: #F8F9FA;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #212529;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #CED4DA;
            border-radius: 5px;
            font-size: 14px;
            transition: border 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #6C757D;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid;
        }

        .stat-card.blue { border-left-color: #3498db; }
        .stat-card.green { border-left-color: #27ae60; }
        .stat-card.orange { border-left-color: #f39c12; }
        .stat-card.purple { border-left-color: #9b59b6; }

        .stat-card h3 {
            color: #6C757D;
            font-size: 12px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #212529;
            line-height: 1.2;
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 5px;
            margin-top: 20px;
            justify-content: center;
            align-items: center;
        }

        .pagination .page-item {
            list-style: none;
        }

        .pagination .page-link {
            padding: 8px 12px;
            border: 1px solid #CED4DA;
            text-decoration: none;
            color: #495057;
            border-radius: 5px;
            display: inline-block;
            transition: all 0.3s;
            background: white;
        }

        .pagination .page-link:hover {
            background: #495057;
            color: white;
            border-color: #495057;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background: #343A40;
            color: white;
            border-color: #343A40;
        }

        .pagination .page-item.disabled .page-link {
            color: #CED4DA;
            cursor: not-allowed;
            background: #f8f9fa;
        }

        .pagination .page-item.disabled .page-link:hover {
            transform: none;
            background: #f8f9fa;
            color: #ccc;
            border-color: #ddd;
        }

        nav[role="navigation"] {
            margin-top: 20px;
        }

        nav[role="navigation"] p {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 10px;
        }

        /* Image preview */
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }

        .thumbnail-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Toko Elektronik</h2>
            <ul>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        Produk
                    </a>
                </li>
                <li style="margin-top: 20px; padding: 0 20px;">
                    <p style="color: #95a5a6; font-size: 11px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Laporan</p>
                </li>
                <li>
                    <a href="{{ route('admin.reports.products') }}" style="background: rgba(52, 152, 219, 0.1);">
                        Laporan Produk (PDF)
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1>@yield('title')</h1>
            </div>

            <div class="content">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
