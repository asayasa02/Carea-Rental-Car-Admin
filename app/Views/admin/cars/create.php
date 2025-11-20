<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="header">
    <h2>Add New Car</h2>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <?= is_array(session()->getFlashdata('errors')) ? implode('<br>', session()->getFlashdata('errors')) : session()->getFlashdata('errors') ?>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="<?= base_url('admin/cars/create') ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" value="<?= old('brand') ?>" required>
        </div>

        <div class="form-group">
            <label>Model</label>
            <input type="text" name="model" value="<?= old('model') ?>" required>
        </div>

        <div class="form-group">
            <label>License Plate</label>
            <input type="text" name="license_plate" value="<?= old('license_plate') ?>" required>
        </div>

        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" value="<?= old('year') ?>">
        </div>
        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" value="<?= old('year') ?>">
        </div>
        <div class="form-group">
            <label>Color</label>
            <input type="text" name="color" value="<?= old('color') ?>">
        </div>

        <div class="form-group">
            <label>Price per Day</label>
            <input type="number" step="0.01" name="price_per_day" value="<?= old('price_per_day') ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="available">Available</option>
                <option value="unavailable">Unavailable</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Add Car</button>
        <a href="<?= base_url('admin/cars') ?>" class="btn btn-danger">Cancel</a>
    </form>
</div>

<?= $this->endSection() ?>