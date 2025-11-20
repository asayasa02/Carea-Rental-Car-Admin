<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Carea Admin' ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #1a1a1a;
            color: #fff;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .logo {
            padding: 0 20px 30px;
            border-bottom: 1px solid #333;
            margin-bottom: 20px;
        }
        .logo h1 {
            font-size: 28px;
            font-weight: 600;
            color: #fff;
        }
        .nav-menu {
            list-style: none;
        }
        .nav-menu li {
            margin: 5px 0;
        }
        .nav-menu a {
            display: block;
            padding: 15px 20px;
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .nav-menu a:hover,
        .nav-menu a.active {
            background: #2a2a2a;
            color: #fff;
            border-left-color: #fff;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }
        .header {
            background: #fff;
            padding: 20px 30px;
            margin: -30px -30px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-bottom: 2px solid #1a1a1a;
        }
        .header h2 {
            font-size: 24px;
            font-weight: 600;
            color: #1a1a1a;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .btn-primary {
            background: #1a1a1a;
            color: #fff;
        }
        .btn-primary:hover {
            background: #333;
        }
        .btn-success {
            background: #28a745;
            color: #fff;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-danger {
            background: #dc3545;
            color: #fff;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-warning {
            background: #ffc107;
            color: #1a1a1a;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #1a1a1a;
            color: #fff;
            font-weight: 600;
        }
        table tr:hover {
            background: #f9f9f9;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #1a1a1a;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #1a1a1a;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            border: 2px solid #1a1a1a;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        .stat-card h3 {
            font-size: 32px;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        .stat-card p {
            color: #666;
            font-size: 14px;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-available {
            background: #28a745;
            color: #fff;
        }
        .badge-rented {
            background: #ffc107;
            color: #1a1a1a;
        }
        .badge-maintenance {
            background: #dc3545;
            color: #fff;
        }
        .badge-active {
            background: #007bff;
            color: #fff;
        }
        .badge-completed {
            background: #28a745;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h1>Carea</h1>
        </div>
        <ul class="nav-menu">
    <li><a href="<?= base_url('admin') ?>" class="<?= uri_string() == 'admin' ? 'active' : '' ?>">Dashboard</a></li>
    <li><a href="<?= base_url('admin/cars') ?>" class="<?= strpos(uri_string(), 'admin/cars') !== false ? 'active' : '' ?>">Cars</a></li>
    <li><a href="<?= base_url('admin/users') ?>" class="<?= strpos(uri_string(), 'admin/users') !== false ? 'active' : '' ?>">Users</a></li>
    <li><a href="<?= base_url('admin/rentals') ?>" class="<?= strpos(uri_string(), 'admin/rentals') !== false ? 'active' : '' ?>">Rentals</a></li>
    <li><a href="<?= base_url('admin/tracker') ?>" class="<?= strpos(uri_string(), 'admin/tracker') !== false ? 'active' : '' ?>">Tracker</a></li>
</ul>
    </div>
    <div class="main-content">
        <?= $this->renderSection('content') ?>
    </div>
</body>
</html>