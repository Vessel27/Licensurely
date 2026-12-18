<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#153a35">
    <title><?= e($title ?? $GLOBALS['config']['app_name']) ?> · <?= e($GLOBALS['config']['app_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/app.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg app-nav">
    <div class="container">
        <a class="navbar-brand brand" href="<?= e(url(\App\Core\Auth::check() ? \App\Core\Auth::landingPath() : '/')) ?>">
            <span class="brand-mark">L</span>
            <span>Licensure<span class="brand-light">ly</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php if (\App\Core\Auth::check()): ?>
                    <a class="nav-link" href="<?= e(url('/dashboard')) ?>">My learning</a>
                    <?php if ((\App\Core\Auth::user()['role'] ?? '') === 'admin'): ?>
                        <a class="nav-link" href="<?= e(url('/admin')) ?>">Admin dashboard</a>
                        <a class="nav-link" href="<?= e(url('/admin/content')) ?>">Manage content</a>
                        <a class="nav-link" href="<?= e(url('/admin/progress')) ?>">Learner progress</a>
                    <?php endif; ?>
                    <span class="nav-user"><?= e(\App\Core\Auth::user()['name']) ?></span>
                    <form method="post" action="<?= e(url('/logout')) ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-light btn-sm nav-logout" type="submit">Sign out</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link" href="<?= e(url('/login')) ?>">Sign in</a>
                    <a class="btn btn-primary btn-sm px-3" href="<?= e(url('/register')) ?>">Get started</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main>
    <div class="container flash-wrap">
        <?php if (!empty($_SESSION['flash'])): ?>
            <?php $notice = $_SESSION['flash']; unset($_SESSION['flash']); ?>
            <div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($notice['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>
    <?php require $viewFile; ?>
</main>
<footer class="footer">
    <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Small steps. Strong foundations. Your next chapter.</span>
        <span>Independent study tool · Not affiliated with the PRC</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
