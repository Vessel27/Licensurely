<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#153a35">
    <title><?= e($title ?? 'Admin') ?> · <?= e($GLOBALS['config']['app_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/app.css')) ?>" rel="stylesheet">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary admin-shell">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link"><?= e(\App\Core\Auth::user()['name'] ?? 'Administrator') ?></span>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= e(url('/admin')) ?>" class="brand-link">
                <span class="brand-image opacity-75">L</span>
                <span class="brand-text fw-light">Licensurely</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <div class="sidebar-user">
                <div class="sidebar-user-mark"><?= e(strtoupper(substr(\App\Core\Auth::user()['name'] ?? 'A', 0, 1))) ?></div>
                <div>
                    <strong><?= e(\App\Core\Auth::user()['name'] ?? 'Administrator') ?></strong>
                    <span>Administrator</span>
                </div>
            </div>
            <nav class="mt-2" aria-label="Admin navigation">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
                    <li class="nav-header">ADMIN WORKSPACE</li>
                    <li class="nav-item">
                        <a href="<?= e(url('/admin')) ?>" class="nav-link <?= $view === 'admin/dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= e(url('/admin/content')) ?>" class="nav-link <?= $view === 'admin/index' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-grid-1x2"></i>
                            <p>Content management</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= e(url('/admin/progress')) ?>" class="nav-link <?= $view === 'admin/progress' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-graph-up-arrow"></i>
                            <p>Learner progress</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= e(url('/admin/reports')) ?>" class="nav-link <?= $view === 'admin/reports' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-bar-chart-line"></i>
                            <p>Question reports</p>
                        </a>
                    </li>
                    <li class="nav-header">SITE</li>
                    <li class="nav-item">
                        <a href="<?= e(url('/dashboard')) ?>" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-up-right"></i>
                            <p>Learner view</p>
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-signout">
                <form method="post" action="<?= e(url('/logout')) ?>" class="m-0">
                    <?= csrf_field() ?>
                    <button class="nav-link" type="submit">
                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Sign out</p>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid">
                <?php if (!empty($_SESSION['flash'])): ?>
                    <?php $notice = $_SESSION['flash']; unset($_SESSION['flash']); ?>
                    <div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="alert">
                        <?= e($notice['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php require $viewFile; ?>
            </div>
        </div>
    </main>

    <footer class="app-footer">
        <strong>Licensurely</strong>
        <span class="float-end d-none d-sm-inline">Admin workspace</span>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>
<?php if (($view ?? '') === 'admin/reports'): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="<?= e(url('/assets/admin-reports.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
