<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .top-alert {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- SUCCESS MESSAGE - TOP LEFT CORNER -->
<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show top-alert">
        <strong>✅ Welcome!</strong> <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Dashboard</h4>
                </div>
                <div class="card-body">
                    <h5>Welcome, <?= esc(session()->get('name')) ?>!</h5>
                    
                    <table class="table table-bordered mt-3">
                        <tr>
                            <th width="30%">Name:</th>
                            <td><?= esc(session()->get('name')) ?></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><?= esc(session()->get('email')) ?></td>
                        </tr>
                        <tr>
                            <th>Role:</th>
                            <td><span class="badge bg-primary"><?= esc(session()->get('role')) ?></span></td>
                        </tr>
                        <tr>
                            <th>User ID:</th>
                            <td><?= esc(session()->get('userID')) ?></td>
                        </tr>
                    </table>
                    
                    <a href="<?= site_url('logout') ?>" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>