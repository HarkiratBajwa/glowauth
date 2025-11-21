<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Register</h1>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success small"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="post" action="/register">
                    <div class="mb-3">
                        <label class="form-label" for="name">Name</label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="<?= htmlspecialchars($oldName ?? '') ?>"
                               class="form-control"
                               required>
                    </div>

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

                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">Confirm Password</label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Create Account</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
