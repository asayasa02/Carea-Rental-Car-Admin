<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Edit User</h2>
</div>

<div class="card">
    <form method="POST" action="/admin/users/update/<?= $user['id'] ?>">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= $user['name'] ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= $user['email'] ?>" required>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= $user['phone'] ?>" required>
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="3"><?= $user['address'] ?? '' ?></textarea>
        </div>
        <div class="form-group">
            <label>License Number</label>
            <input type="text" name="license_number" value="<?= $user['license_number'] ?? '' ?>">
        </div>
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="/admin/users" class="btn btn-danger">Cancel</a>
    </form>
</div>
<?= $this->endSection() ?>