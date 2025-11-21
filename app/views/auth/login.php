<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Login</h1>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" action="/login">
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="<?= htmlspecialchars($oldEmail ?? '') ?>"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Login</button>
                </form>

                <p class="mt-3 mb-0 small text-muted">
                    Don't have an account?
                    <a href="/register">Register here</a>.
                </p>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
