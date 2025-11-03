<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'About Page') ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">ITE311</a>
            <div>
                <a class="nav-link d-inline text-white" href="<?= base_url('/') ?>">Home</a>
                <a class="nav-link d-inline text-white" href="<?= base_url('about') ?>">About</a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-body text-center">
                <h1 class="text-primary">About Page</h1>
                <p class="mt-3">
                    Welcome to the <strong>About Page</strong> of our <em>ITE311 CodeIgniter Application</em>.  
                    This page was created as part of our <b>Routing and MVC Structure</b> laboratory exercise.
                </p>
                <a href="<?= base_url('/') ?>" class="btn btn-success mt-3">⬅ Back to Home</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
