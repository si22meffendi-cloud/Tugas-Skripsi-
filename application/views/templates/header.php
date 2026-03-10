<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Katalog Perpustakaan'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --bg-light: #f8f9fa;
        }
        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), #34495e) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
        }
        .navbar-brand i {
            color: #f39c12;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 2.5rem 0;
            margin-bottom: 2rem;
        }
        .hero-section h1 {
            font-weight: 700;
        }
        .search-box {
            max-width: 600px;
            margin: 0 auto;
        }
        .search-box .form-control {
            border-radius: 25px 0 0 25px;
            padding: 12px 20px;
            border: none;
            font-size: 1rem;
        }
        .search-box .btn {
            border-radius: 0 25px 25px 0;
            padding: 12px 25px;
        }
        .book-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .book-card .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            min-height: 80px;
            display: flex;
            align-items: center;
        }
        .book-card .card-header h6 {
            margin: 0;
            font-weight: 600;
            line-height: 1.4;
        }
        .book-card .card-body {
            padding: 20px;
        }
        .book-info-label {
            font-size: 0.78rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .book-info-value {
            font-size: 0.9rem;
            color: #2c3e50;
        }
        .badge-eksemplar {
            background-color: #27ae60;
        }
        .badge-tahun {
            background-color: #e67e22;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            text-align: center;
            padding: 30px 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-card .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .stat-card .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
        }
        .pagination .page-link {
            border-radius: 8px;
            margin: 0 3px;
            border: none;
            color: var(--primary-color);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        .detail-table th {
            width: 200px;
            background-color: #f8f9fa;
            color: var(--primary-color);
            font-weight: 600;
        }
        .footer {
            background-color: var(--primary-color);
            color: #adb5bd;
            padding: 20px 0;
            margin-top: 3rem;
        }
        .result-info {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo base_url(); ?>">
                <i class="bi bi-book-half"></i> Perpustakaan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url(); ?>">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('katalog/statistik'); ?>">
                            <i class="bi bi-bar-chart"></i> Statistik
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
