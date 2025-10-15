<?php
$title = "Book";
include "template/header.php";
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <a href="/">Back To Home</a>
        <p>List Book</p>
        <?php if ($isLogin) : ?>
            <a href="/logout">Logout</a>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION["success"])) : ?>
        <div class="alert alert-success" role="alert">
            <?= $_SESSION["success"] ?>
        </div>
        <?php unset($_SESSION["success"]); ?>
    <?php endif ?>

    <?php if (isset($_SESSION["ERROR"])) : ?>
        <div class="alert alert-danger" role="alert">
            <?= $_SESSION["ERROR"] ?>
        </div>
        <?php unset($_SESSION["ERROR"]); ?>
    <?php endif ?>

    <?php if ($isLogin) : ?>
        <div class="mb-3">
            <a href="/create-book" class="btn btn-primary">Create New Book</a>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year</th>
                    <th>Qty</th>
                    <th>Category</th>
                    <?php if ($isLogin) : ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['books'] as $book) : ?>
                    <tr>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= $book['year'] ?></td>
                        <td><?= $book['qty'] ?></td>
                        <td><?= htmlspecialchars($book['category_name']) ?></td>
                        <?php if ($isLogin) : ?>
                            <td>
                                <a href="/book/<?= $book['id'] ?>/edit" class="btn btn-warning btn-sm">Edit</a>
                                <form action="/book/<?= $book['id'] ?>/delete" method="POST" style="display: inline;">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "template/footer.php" ?>