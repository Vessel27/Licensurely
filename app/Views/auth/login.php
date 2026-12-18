<section class="auth-section">
    <div class="auth-card">
        <div class="auth-icon">↗</div>
        <span class="section-kicker">WELCOME BACK</span>
        <h1>Pick up where<br>you left off.</h1>
        <p class="text-muted mb-4">Sign in with your email. Administrator accounts open the admin workspace.</p>
        <form method="post" action="<?= e(url('/login')) ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" autocomplete="email" required></div>
            <div class="mb-4"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
            <button class="btn btn-primary w-100" type="submit">Sign in <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">New here? <a href="<?= e(url('/register')) ?>">Create your free account</a></p>
    </div>
</section>
