<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'GlowAuth') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">GlowAuth</a>
        <div class="d-flex">
            <a href="/dashboard" class="nav-link text-white">Dashboard</a>
            <a href="/login" class="nav-link text-white">Login</a>
            <a href="/register" class="nav-link text-white">Register</a>
            <a href="/logout" class="nav-link text-white">Logout</a>
        </div>
    </div>
</nav>

<main class="container">
    <?= $content ?? '' ?>
</main>

<footer class="text-center mt-5 mb-3 text-muted">
    <small>GlowAuth – Tiny PHP authentication micro-framework.</small>
</footer>

</body>
</html>
