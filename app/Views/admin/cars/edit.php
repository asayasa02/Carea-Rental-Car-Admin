<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Edit Car</h2>
</div>

<div class="card">
   <form method="POST" action="<?= base_url('admin/cars/edit/'.$car['id']) ?>">
    <?= csrf_field() ?>
        <div class="form-group">
            <label for="license_plate">License Plate
                <?php
                    $errs = session()->getFlashdata('errors') ?? [];
                    $showDot = is_array($errs) && !empty($errs['license_plate']);
                ?>
                <?php if ($showDot): ?>
                    <span style="display:inline-block;width:8px;height:8px;background:#dc3545;border-radius:50%;margin-left:8px;vertical-align:middle;"></span>
                <?php endif; ?>
            </label>
            <input type="text" id="license_plate" name="license_plate" class="form-control" value="<?= old('license_plate', $car['license_plate'] ?? '') ?>" required>
            <?php if (is_array($errs) && !empty($errs['license_plate'])): ?>
                <div class="text-danger" style="margin-top:6px;font-size:13px;"><?= esc($errs['license_plate']) ?></div>
            <?php elseif (is_string($errs) && !empty($errs)): ?>
                <div class="text-danger" style="margin-top:6px;font-size:13px;"><?= esc($errs) ?></div>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" value="<?= $car['brand'] ?>" required>
        </div>
        <div class="form-group">
            <label>Model</label>
            <input type="text" name="model" value="<?= $car['model'] ?>" required>
        </div>
        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" value="<?= $car['year'] ?>" required>
        </div>
        <div class="form-group">
            <label>Color</label>
            <input type="text" name="color" value="<?= $car['color'] ?>" required>
        </div>
        <div class="form-group">
    <label>Price Per Day (Rp)</label>
    <input type="number" step="0.01" name="price_per_day"
           value="<?= $car['price_per_day'] ?>" required>
</div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="available" <?= $car['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                <option value="rented" <?= $car['status'] == 'rented' ? 'selected' : '' ?>>Rented</option>
                <option value="maintenance" <?= $car['status'] == 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Car</button>
        <a href="<?= base_url('admin/cars') ?>" class="btn btn-danger">Cancel</a>
    </form>
</div>
<?= $this->endSection() ?>