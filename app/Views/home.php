<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/ITE311-VALENZUELA/public">ITE311</a>
            <div>
                <a class="nav-link d-inline text-white" href="/ITE311-VALENZUELA/public/">Home</a>
                <a class="nav-link d-inline text-white" href="/ITE311-VALENZUELA/public/about">About</a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-body text-center">
                <h1 class="text-primary"><?= $title ?></h1>
                <p class="mt-3">
                    Welcome to the <strong>Home Page</strong> of our <em>ITE311 CodeIgniter Application</em>.  
                    Use the navigation bar to visit other pages like <b>About</b>.
                </p>
                <a href="/ITE311-VALENZUELA/public/about" class="btn btn-primary mt-3">Go to About Page ➡</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
