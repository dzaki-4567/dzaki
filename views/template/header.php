<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Library Management' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        a{
            text-decoration: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Library Management</a>
            <div class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['is_login']) && $_SESSION['is_login']) : ?>
                    <span class="navbar-text me-3">
                        Welcome, <?= $_SESSION['full_name'] ?>
                    </span>
                    <a class="nav-link" href="/dashboard">Dashboard</a>
                    <a class="nav-link" href="/logout">Logout</a>
                <?php else : ?>
                    <a class="nav-link" href="/auth">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>