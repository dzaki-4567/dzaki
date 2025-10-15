<?php
$title = "CREATE BOOK";
require_once "views/template/header.php";
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <a href="/dashboard">Back To Dashboard</a>
        <p>Create Book</p>
    </div>

    <?php if (isset($_SESSION["ERROR"])) : ?>
        <div class="alert alert-danger" role="alert">
            <?= $_SESSION["ERROR"] ?>
        </div>
        <?php unset($_SESSION["ERROR"]); ?>
    <?php endif ?>

    <form method="POST" action="/book">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="category_id">Choose Category</label>
                    <select class="form-control" name="category_id" required>
                        <option value="">-- Choose Category --</option>
                        <?php foreach ($data as $category) : ?>
                            <option value="<?= $category['id'] ?>">
                                <?= $category['category_name'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="title">Title</label>
                    <input
                        class="form-control"
                        name="title"
                        placeholder="Title"
                        required />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="author">Author</label>
                    <input
                        class="form-control"
                        name="author"
                        placeholder="Author"
                        required />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="year">Year</label>
                    <input
                        type="number"
                        class="form-control"
                        name="year"
                        placeholder="Year"
                        min="1000"
                        max="<?= date('Y') ?>"
                        required />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="qty">Qty</label>
                    <input
                        type="number"
                        class="form-control"
                        name="qty"
                        placeholder="Qty"
                        min="1"
                        required />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <button class="btn btn-success" type="submit">Submit</button>
            </div>
        </div>
    </form>
</div>

<?php require_once "views/template/footer.php" ?>