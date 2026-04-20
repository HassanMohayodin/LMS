<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Library Management System') ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-bg: #f8f9fc;
            --brand-color: #4361ee;
            --brand-hover: #3a0ca3;
            --text-dark: #2b2d42;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-container { flex: 1; }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        .btn-brand {
            background: var(--brand-color);
            color: white;
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 20px;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-brand:hover {
            background: var(--brand-hover);
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
            border-color: var(--brand-color);
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--brand-color) !important;
            font-size: 1.5rem;
        }
        /* ── Global Responsive ── */
        img { max-width: 100%; height: auto; }
        .table-responsive { -webkit-overflow-scrolling: touch; }
        @media (max-width: 768px) {
            .glass-card { border-radius: 12px; }
            h3.fw-bold { font-size: 1.4rem; }
            .btn-brand { padding: 8px 16px; font-size: .9rem; }
        }
        @media (max-width: 576px) {
            .col-md-4, .col-md-8, .col-md-6, .col-md-3, .col-md-9 { width: 100% !important; }
            .d-flex.gap-3 { gap: .75rem !important; }
        }
    </style>
</head>
<body>
