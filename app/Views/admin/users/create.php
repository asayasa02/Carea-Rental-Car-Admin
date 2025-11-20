<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Add New User</h2>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <?php 
        $errors = session()->getFlashdata('errors');
        if (is_array($errors)) {
            foreach ($errors as $error) {
                echo $error . '<br>';
            }
        } else {
            echo $errors;
        }
        ?>
    </div>
<?php endif; ?>

<div class="card">
   <form method="post" action="<?= base_url('admin/users/create') ?>">
    <?= csrf_field() ?>
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= old('name') ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= old('email') ?>" required>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= old('phone') ?>" required>
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="3"><?= old('address') ?></textarea>
        </div>
        <div class="form-group">
            <label>License Number</label>
            <input type="text" name="license_number" value="<?= old('license_number') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Add User</button>
        <a href="/admin/users" class="btn btn-danger">Cancel</a>
    </form>
</div>
<?= $this->endSection() ?>