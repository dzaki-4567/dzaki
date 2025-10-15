<?php
$title = "REGISTER";
include "template/header.php";
?>

<div class="container m-5">
    <div class="d-flex justify-content-center">
        <div class="card p-3" style="width: 25rem;">

            <?php if (isset($_SESSION["ERROR"])) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= $_SESSION["ERROR"] ?>
                </div>
            <?php 
                unset($_SESSION["ERROR"]);
            endif ?>

            <?php if (isset($_SESSION["success"])) : ?>
                <div class="alert alert-success" role="alert">
                    <?= $_SESSION["success"] ?>
                </div>
            <?php 
                unset($_SESSION["success"]);
            endif ?>

            <h4 class="text-center">Create New Member</h4>
            <form method="post" action="/create-member">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input
                        placeholder="Enter full name"
                        type="text"
                        class="form-control"
                        name="full_name"
                        value="<?= isset($_SESSION['full_name']) ? $_SESSION['full_name'] : "" ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        placeholder="Enter email address"
                        type="email"
                        class="form-control"
                        name="email"
                        value="<?= isset($_SESSION['email']) ? $_SESSION['email'] : "" ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input
                        placeholder="Enter phone number"
                        type="tel"
                        class="form-control"
                        name="phone"
                        value="<?= isset($_SESSION['phone']) ? $_SESSION['phone'] : "" ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        placeholder="Enter password"
                        type="password"
                        class="form-control"
                        name="password"
                        required>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-control" name="role" required>
                        <option value="">-- Select Role --</option>
                        <?php foreach ($data as $role) : ?>
                            <option value="<?= $role['id'] ?>">
                                <?= $role['role_name'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Create Member</button>
                </div>
            </form>
            <div class="text-center mt-3">
                <a href="/auth">Back to Login</a>
            </div>
        </div>
    </div>
</div>

<?php include "template/footer.php" ?>