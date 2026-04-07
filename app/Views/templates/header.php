<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) : 'Dashboard' ?> - <?= \App\Helpers\SettingsHelper::getCompanyName() ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    <?php $favicon = \App\Helpers\SettingsHelper::getFavicon(); ?>
    <?php if ($favicon): ?>
        <link rel="icon" type="image/x-icon" href="<?= base_url($favicon) ?>">
        <link rel="shortcut icon" href="<?= base_url($favicon) ?>">
    <?php else: ?>
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍡</text></svg>">
    <?php endif; ?>

    <?php $companyLogoForBg = \App\Helpers\SettingsHelper::getCompanyLogo(); ?>

    <style>
        /* ── Palette ── */
        :root {
            --choco:       #3B1F0E;
            --choco-mid:   #6B3A22;
            --choco-soft:  #A0622D;
            --matcha:      #6B8F2E;
            --matcha-mid:  #8FB347;
            --matcha-glow: #C8E07A;
            --cream:       #FDF6EC;
            --cream-warm:  #F5E6C8;
            --white:       #FFFFFF;
            --sidebar-w:   220px;
        }

        /* ── Global ── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Nunito', 'Segoe UI', sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* ── Logo watermark background ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            <?php if ($companyLogoForBg): ?>
            background-image: url('<?= base_url($companyLogoForBg) ?>');
            background-repeat: repeat;
            background-size: 120px 120px;
            <?php else: ?>
            background-image: radial-gradient(circle, var(--matcha-glow) 2px, transparent 2px),
                              radial-gradient(circle, var(--cream-warm) 2px, transparent 2px);
            background-size: 40px 40px, 40px 40px;
            background-position: 0 0, 20px 20px;
            <?php endif; ?>
            opacity: 0.06;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Floating animated mochi blobs ── */
        .mochi-blob {
            position: fixed;
            border-radius: 60% 40% 50% 55% / 55% 60% 40% 50%;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
        }
        .mochi-blob-1 {
            width: 300px; height: 300px;
            background: var(--choco);
            top: -80px; left: -80px;
            animation: blobFloat 9s ease-in-out infinite alternate;
        }
        .mochi-blob-2 {
            width: 220px; height: 220px;
            background: var(--matcha);
            bottom: -60px; right: -60px;
            animation: blobFloat 11s ease-in-out infinite alternate-reverse;
        }
        .mochi-blob-3 {
            width: 160px; height: 160px;
            background: var(--choco-soft);
            top: 45%; right: 3%;
            animation: blobFloat 7s ease-in-out infinite alternate;
        }

        @keyframes blobFloat {
            from { transform: translateY(0)   rotate(0deg)  scale(1); }
            to   { transform: translateY(24px) rotate(10deg) scale(1.06); }
        }

        /* ── Sidebar ── */
        .sidebar {
            min-height: 100vh;
            width: var(--sidebar-w);
            background: var(--choco);
            border-right: 4px solid var(--matcha);
            position: relative;
            z-index: 10;
            box-shadow: 4px 0 20px rgba(59,31,14,.25);
        }

        /* scalloped right edge */
        .sidebar::after {
            content: '';
            position: absolute;
            top: 0; right: -12px;
            width: 12px; height: 100%;
            background: repeating-linear-gradient(
                180deg,
                var(--matcha) 0px, var(--matcha) 18px,
                transparent 18px, transparent 24px
            );
            opacity: 0.5;
        }

        .sidebar .nav-link {
            color: var(--cream-warm);
            border-radius: 20px;
            margin: 3px 10px;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 0.88rem;
            transition: all 0.25s cubic-bezier(0.34,1.56,0.64,1);
            border: 2px solid transparent;
            position: relative;
            z-index: 1;
        }

        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--choco);
            background: var(--matcha-glow);
            border-color: var(--matcha);
            transform: translateX(6px) scale(1.02);
            box-shadow: 0 4px 12px rgba(107,143,46,.35);
        }

        /* bounce-in animation for nav items */
        .sidebar .nav-item {
            animation: navBounce 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
        }
        .sidebar .nav-item:nth-child(1)  { animation-delay: 0.05s; }
        .sidebar .nav-item:nth-child(2)  { animation-delay: 0.10s; }
        .sidebar .nav-item:nth-child(3)  { animation-delay: 0.15s; }
        .sidebar .nav-item:nth-child(4)  { animation-delay: 0.20s; }
        .sidebar .nav-item:nth-child(5)  { animation-delay: 0.25s; }
        .sidebar .nav-item:nth-child(6)  { animation-delay: 0.30s; }
        .sidebar .nav-item:nth-child(7)  { animation-delay: 0.35s; }
        .sidebar .nav-item:nth-child(8)  { animation-delay: 0.40s; }
        .sidebar .nav-item:nth-child(9)  { animation-delay: 0.45s; }
        .sidebar .nav-item:nth-child(10) { animation-delay: 0.50s; }

        @keyframes navBounce {
            from { opacity: 0; transform: translateX(-30px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* Sidebar brand area */
        .sidebar-brand {
            padding: 20px 16px 10px;
            text-align: center;
            border-bottom: 2px dashed rgba(200,224,122,.3);
            margin-bottom: 8px;
        }

        .sidebar-brand h4 {
            color: var(--cream-warm);
            font-weight: 900;
            font-size: 1rem;
            margin: 0;
        }

        /* Sidebar user dropdown */
        .sidebar-user {
            padding: 10px 16px;
        }
        .sidebar-user a {
            color: var(--cream-warm) !important;
            font-weight: 700;
            font-size: 0.88rem;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 16px;
            transition: background 0.2s;
        }
        .sidebar-user a:hover {
            background: rgba(255,255,255,0.1);
        }

        /* ── Main content ── */
        .main-content {
            background-color: transparent;
            min-height: 100vh;
            position: relative;
            z-index: 1;
            animation: mainFadeIn 0.6s ease both;
        }

        @keyframes mainFadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Page header ── */
        .page-header {
            border-bottom: 2.5px solid var(--choco) !important;
        }

        .h2, h1.h2 {
            color: var(--choco);
            font-weight: 900;
            font-size: 1.6rem;
            position: relative;
        }
        .h2::after, h1.h2::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 48px; height: 4px;
            background: var(--matcha);
            border-radius: 4px;
        }

        /* ── Cards ── */
        .card {
            border: 2.5px solid var(--choco) !important;
            border-radius: 24px !important;
            box-shadow: 0 6px 0 var(--choco-mid), 0 12px 28px rgba(59,31,14,.12) !important;
            background: rgba(255,255,255,0.95) !important;
            backdrop-filter: blur(8px);
            transition: transform 0.25s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.25s ease;
            animation: cardPop 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
        }

        .card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 12px 0 var(--choco-mid), 0 20px 40px rgba(59,31,14,.2) !important;
        }

        @keyframes cardPop {
            from { opacity: 0; transform: scale(0.92) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .card-header {
            background: var(--matcha) !important;
            border-bottom: 2px solid var(--choco) !important;
            border-radius: 22px 22px 0 0 !important;
            color: var(--white) !important;
            font-weight: 800 !important;
            font-size: 0.9rem;
            letter-spacing: 0.04em;
        }

        /* ── Stats cards ── */
        .stats-card {
            border: 2.5px solid var(--choco) !important;
            border-radius: 24px !important;
            background: var(--white) !important;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 0 var(--choco-mid), 0 10px 24px rgba(59,31,14,.1) !important;
            transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.3s;
            animation: cardPop 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--choco), var(--matcha), var(--choco));
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0%   { background-position: -200% 0; }
            100% { background-position:  200% 0; }
        }

        .stats-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 14px 0 var(--choco-mid), 0 24px 40px rgba(59,31,14,.22) !important;
        }

        /* delay each stat card */
        .stats-card:nth-child(1) { animation-delay: 0.1s; }
        .stats-card:nth-child(2) { animation-delay: 0.2s; }
        .stats-card:nth-child(3) { animation-delay: 0.3s; }
        .stats-card:nth-child(4) { animation-delay: 0.4s; }

        /* ── Border accents ── */
        .border-left-primary { border-left: 5px solid var(--choco) !important; }
        .border-left-success { border-left: 5px solid var(--matcha) !important; }
        .border-left-info    { border-left: 5px solid var(--matcha-mid) !important; }
        .border-left-warning { border-left: 5px solid var(--choco-soft) !important; }

        /* ── Text colors ── */
        .text-primary           { color: var(--choco) !important; }
        .text-primary-on-dark   { color: var(--white) !important; }
        .text-white             { color: var(--white) !important; }
        .text-success           { color: var(--matcha) !important; }
        .text-info              { color: var(--matcha-mid) !important; }
        .text-warning           { color: var(--choco-soft) !important; }

        /* ── Buttons ── */
        .btn-outline-primary {
            border: 2.5px solid var(--choco);
            color: var(--choco);
            border-radius: 14px;
            font-weight: 800;
            transition: all 0.2s cubic-bezier(0.34,1.56,0.64,1);
        }
        .btn-outline-primary:hover {
            background: var(--choco);
            border-color: var(--choco);
            color: var(--cream-warm);
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 5px 0 var(--choco-mid);
        }

        .btn-outline-white {
            border: 2.5px solid var(--cream-warm);
            color: var(--cream-warm);
            border-radius: 14px;
            font-weight: 800;
            transition: all 0.2s cubic-bezier(0.34,1.56,0.64,1);
        }
        .btn-outline-white:hover {
            background: var(--cream-warm);
            color: var(--choco);
            transform: translateY(-3px) scale(1.04);
        }

        .btn-outline-primary-on-dark {
            border: 2.5px solid var(--white);
            color: var(--white);
            border-radius: 14px;
            font-weight: 800;
            transition: all 0.2s cubic-bezier(0.34,1.56,0.64,1);
        }
        .btn-outline-primary-on-dark:hover {
            background: var(--white);
            color: var(--choco);
            transform: translateY(-3px) scale(1.04);
        }

        /* ── Navbar brand ── */
        .navbar-brand {
            font-weight: 900;
            color: var(--choco);
        }

        /* ── Table ── */
        .table {
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255,255,255,0.8);
        }
        .table th {
            background: var(--choco) !important;
            color: var(--cream-warm) !important;
            border: none !important;
            font-weight: 800;
            letter-spacing: 0.04em;
            font-size: 0.82rem;
        }
        .table td {
            font-weight: 600;
            color: var(--choco-mid);
            border-color: var(--cream-warm) !important;
        }
        .table tbody tr {
            transition: background 0.2s, transform 0.2s;
        }
        .table tbody tr:hover {
            background: var(--cream-warm) !important;
            transform: scale(1.005);
        }

        /* ── Activity items ── */
        .activity-item {
            background: rgba(255,255,255,0.75);
            border-radius: 16px;
            padding: 14px 16px;
            border-left: 4px solid var(--matcha);
            transition: all 0.25s cubic-bezier(0.34,1.56,0.64,1);
        }
        .activity-item:hover {
            background: var(--white);
            transform: translateX(8px) scale(1.01);
            box-shadow: 0 4px 16px rgba(59,31,14,.1);
        }

        /* ── Badges ── */
        .badge {
            border-radius: 10px;
            padding: 5px 12px;
            font-weight: 700;
        }

        /* ── Alerts ── */
        .alert-success {
            background: #f0fce8 !important;
            border: 2px solid var(--matcha) !important;
            color: var(--matcha) !important;
            border-radius: 16px !important;
            font-weight: 700;
        }
        .alert-danger {
            background: #fff0f0 !important;
            border: 2px solid #c0392b !important;
            color: #8b2020 !important;
            border-radius: 16px !important;
            font-weight: 700;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--cream-warm); }
        ::-webkit-scrollbar-thumb { background: var(--choco-soft); border-radius: 8px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--choco); }

        /* ── Kawaii bounce on page load for main row ── */
        .row > .col-md-9, .row > .col-lg-10 {
            animation: mainFadeIn 0.55s ease both 0.1s;
        }
    </style>
</head>
<body>
    <!-- Floating blobs -->
    <div class="mochi-blob mochi-blob-1"></div>
    <div class="mochi-blob mochi-blob-2"></div>
    <div class="mochi-blob mochi-blob-3"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="sidebar-brand text-center mb-4">
                        <?php $companyLogo = \App\Helpers\SettingsHelper::getCompanyLogo(); ?>
                        <h4 class="text-white">
                            <?php if ($companyLogo): ?>
                                <img src="<?= base_url($companyLogo) ?>" alt="Company Logo" style="max-height: 30px; margin-right: 8px; vertical-align: middle;">
                            <?php else: ?>
                                <i class="fas fa-building me-2"></i>
                            <?php endif; ?>
                            <?= \App\Helpers\SettingsHelper::getCompanyName() ?>
                        </h4>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/dashboard')) !== false) echo 'active'; ?>" 
                               href="<?= site_url('/dashboard') ?>">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        
                        <?php 
                        $userModel = new \App\Models\UserModel();
                        $userId = session()->get('user_id');
                        $userPermissions = array_column($userModel->getUserPermissions($userId), 'name');
                        ?>
                        
                        <?php if (in_array('user_view', $userPermissions) || in_array('user_edit', $userPermissions) || in_array('user_delete', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/permissions')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/permissions'); ?>">
                                <i class="fas fa-shield-alt me-2"></i>Permissions
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('user_view', $userPermissions) || in_array('user_edit', $userPermissions) || in_array('user_delete', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/users')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/users'); ?>">
                                <i class="fas fa-users-cog me-2"></i>User Management
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('money_view', $userPermissions) || in_array('money_create', $userPermissions) || in_array('money_edit', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/money')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/money'); ?>">
                                <i class="fas fa-wallet me-2"></i>Money Management
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('transaction_view', $userPermissions) || in_array('transaction_create', $userPermissions) || in_array('transaction_edit', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/transaction')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/transaction'); ?>">
                                <i class="fas fa-exchange-alt me-2"></i>Transactions
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('storage_view', $userPermissions) || in_array('storage_create', $userPermissions) || in_array('storage_edit', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/storage')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/storage'); ?>">
                                <i class="fas fa-warehouse me-2"></i>Storage
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('hr_view', $userPermissions) || in_array('hr_create', $userPermissions) || in_array('hr_edit', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/hr')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/hr'); ?>">
                                <i class="fas fa-users me-2"></i>Human Resources
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array('promotion_view', $userPermissions) || in_array('promotion_create', $userPermissions) || in_array('promotion_edit', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/promotion')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/promotion'); ?>">
                                <i class="fas fa-tags me-2"></i>Promotions
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/logs')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/logs'); ?>">
                                <i class="fas fa-history me-2"></i>Activity Logs
                            </a>
                        </li>
                        
                        <?php if (in_array('settings_view', $userPermissions) || in_array('settings_edit', $userPermissions) || in_array('settings_backup', $userPermissions)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos(current_url(), site_url('/settings')) !== false) echo 'active'; ?>" 
                               href="<?php echo site_url('/settings'); ?>">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <hr class="text-white-50">
                    
                    <div class="sidebar-user dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" 
                           id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-2"></i>
                            <strong><?= session()->get('full_name') ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="<?= site_url('/auth/profile') ?>">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= site_url('/auth/logout') ?>">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom page-header">
                    <h1 class="h2"><?= isset($title) ? esc($title) : 'Dashboard' ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                <?= \App\Helpers\SettingsHelper::formatDateTime(date('Y-m-d H:i:s')) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>