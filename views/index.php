<?php
$title = "HOME";
include "template/header.php";
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12 text-center">
            <h1>Welcome to Library Management System</h1>
            <p class="lead">Manage your books and members efficiently</p>
            
            <?php if ($isLogin) : ?>
                <div class="alert alert-success">
                    You are logged in as <?= $_SESSION['full_name'] ?> (<?= $_SESSION['role'] ?>)
                </div>
                <div class="mt-4">
                    <a href="/dashboard" class="btn btn-primary btn-lg me-3">Go to Dashboard</a>
                    <a href="/book" class="btn btn-success btn-lg me-3">View Books</a>
                    <a href="/logout" class="btn btn-secondary btn-lg">Logout</a>
                </div>
            <?php else : ?>
                <div class="mt-4">
                    <a href="/auth" class="btn btn-primary btn-lg me-3">Login</a>
                    <a href="/book" class="btn btn-success btn-lg">View Books</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Book Management</h5>
                    <p class="card-text">Browse and manage library books</p>
                    <a href="/book" class="btn btn-outline-primary">View Books</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">User Access</h5>
                    <p class="card-text">Login to access admin features</p>
                    <a href="/auth" class="btn btn-outline-success">Login</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Admin Dashboard</h5>
                    <p class="card-text">Full management system</p>
                    <?php if ($isLogin) : ?>
                        <a href="/dashboard" class="btn btn-outline-info">Dashboard</a>
                    <?php else : ?>
                        <span class="text-muted">Login required</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "template/footer.php" ?>