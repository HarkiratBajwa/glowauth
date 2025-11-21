<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Welcome, <?= htmlspecialchars($user['name'] ?? 'Guest') ?> 👋</h1>

                <p class="mb-3">
                    You are logged in with:
                    <strong><?= htmlspecialchars($user['email'] ?? '') ?></strong>
                </p>

                <p>
                    This dashboard page is <strong>protected</strong> by GlowAuth.
                    Only authenticated users can access it.
                </p>

                <a href="/logout" class="btn btn-outline-dark btn-sm mt-3">Logout</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
