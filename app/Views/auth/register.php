<section class="auth-section">
    <div class="auth-card">
        <div class="auth-icon">✦</div>
        <span class="section-kicker">YOUR NEXT CHAPTER STARTS HERE</span>
        <h1>Make a little<br>space to grow.</h1>
        <p class="text-muted mb-4">Create an account to save your practice progress.</p>
        <form method="post" action="<?= e(url('/register')) ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="name">Your name</label><input class="form-control" id="name" name="name" maxlength="120" autocomplete="name" required></div>
            <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" maxlength="190" autocomplete="email" required></div>
            <div class="mb-4"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><div class="form-text">Use at least 8 characters.</div></div>
            <button class="btn btn-primary w-100" type="submit">Create account <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">Already have an account? <a href="<?= e(url('/login')) ?>">Sign in</a></p>
    </div>
</section>
