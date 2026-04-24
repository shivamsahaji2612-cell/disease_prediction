<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Disease Prediction System') ?> - Disease Prediction System</title>
    <meta name="description" content="<?= esc($pageDescription ?? 'AI-powered Disease Prediction System that analyzes your symptoms and predicts possible diseases using rule-based logic.') ?>">
    <meta name="base-url" content="<?= base_url('/') ?>">
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <!-- Particles Background -->
    <div class="particles" id="particles"></div>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top glass-nav" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
                <div class="brand-icon">
                    <i class="fas fa-dna"></i>
                </div>
                <span class="brand-text">HealthPredict</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>" href="<?= base_url('/') ?>">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    
                    <?php if ($isLoggedIn ?? false): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                            <i class="fas fa-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'predict' ? 'active' : '' ?>" href="<?= base_url('predict') ?>">
                            <i class="fas fa-stethoscope"></i> Predict
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'cancer' ? 'active' : '' ?>" href="<?= base_url('cancer-check') ?>">
                            <i class="fas fa-dna"></i> Cancer DNA
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'history' ? 'active' : '' ?>" href="<?= base_url('history') ?>">
                            <i class="fas fa-clock-rotate-left"></i> History
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'about' ? 'active' : '' ?>" href="<?= base_url('about') ?>">
                            <i class="fas fa-circle-info"></i> About
                        </a>
                    </li>
                    
                    <?php if ($isLoggedIn ?? false): ?>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle user-badge" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                <?= strtoupper(substr($session->get('user_name') ?? 'U', 0, 1)) ?>
                            </div>
                            <?= esc($session->get('user_name') ?? 'User') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end glass-dropdown">
                            <li><a class="dropdown-item" href="<?= base_url('dashboard') ?>"><i class="fas fa-chart-line me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('history') ?>"><i class="fas fa-clock-rotate-left me-2"></i>My Reports</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-right-from-bracket me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-primary btn-sm px-3" href="<?= base_url('login') ?>">
                            <i class="fas fa-right-to-bracket me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="btn btn-primary btn-sm px-3" href="<?= base_url('register') ?>">
                            <i class="fas fa-user-plus me-1"></i> Register
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="container" style="padding-top: 90px;">
        <div class="alert alert-success alert-dismissible fade show glass-alert" role="alert">
            <i class="fas fa-circle-check me-2"></i>
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
    <div class="container" style="padding-top: 90px;">
        <div class="alert alert-danger alert-dismissible fade show glass-alert" role="alert">
            <i class="fas fa-circle-exclamation me-2"></i>
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="main-content">
