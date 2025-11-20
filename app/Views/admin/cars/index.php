<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header"><h2>Manage Cars</h2></div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card" style="padding:16px;">
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:12px;">
        <form method="get" action="<?= base_url('admin/cars') ?>" style="flex:1;display:flex;gap:0;">
            <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Search cars (brand, model, plate)" style="flex:1;padding:8px;border:1px solid #dcdcdc;border-radius:6px 0 0 6px;">
            <button type="submit" style="padding:8px 12px;background:#3070d3;color:#fff;border-radius:0 6px 6px 0;border:1px solid #3070d3;">Search</button>
            <?php if (!empty($q)): ?><a href="<?= base_url('admin/cars') ?>" style="margin-left:8px;align-self:center;color:#666;text-decoration:underline;">Clear</a><?php endif; ?>
        </form>
        <a href="<?= base_url('admin/cars/create') ?>" class="btn btn-primary" style="padding:8px 12px;background:#28a745;color:#fff;border-radius:6px;text-decoration:none;">Add Car</a>
    </div>

    <?php if (!empty($cars)): ?>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
        <?php foreach ($cars as $car): ?>
            <div style="border:1px solid #eef0f2;padding:8px 10px;border-radius:8px;background:#fbfcfd;min-width:180px;">
                <div style="font-weight:600;font-size:14px;"><?= esc($car['brand'].' '.$car['model']) ?></div>
                <div style="font-size:12px;color:#666;"><?= esc($car['license_plate'] ?? '—') ?></div>
                  <div style="font-size:12px;color:#666;"><?= esc($car['color'] ?? '—') ?></div>
                <div style="font-size:12px;color:#444;margin-top:6px;">Status: <?= esc($car['status'] ?? '—') ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($cars)): ?>
    <div style="overflow:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f6f8fa;text-align:left;">
                <th style="padding:10px;">ID</th><th style="padding:10px;">Brand / Model</th><th style="padding:10px;">Plate</th><th style="padding:10px;">Year</th><th style="padding:10px;">Price/day</th><th style="padding:10px;">Status</th><th style="padding:10px;">Color</th><th style="padding:10px;">Actions</th>
            </tr></thead>
            <tbody>
                <?php foreach ($cars as $c): ?>
              <tr>
    <td style="padding:10px;"><?= esc($c['id']) ?></td>
    <td style="padding:10px;"><?= esc($c['brand'].' '.$c['model']) ?></td>
    <td style="padding:10px;"><?= esc($c['license_plate'] ?? '') ?></td>
    <td style="padding:10px;"><?= esc($c['year'] ?? '') ?></td>

    <!-- Price/day (posisi benar) -->
    <td style="padding:10px;border-bottom:1px solid #f0f0f0;" class="price-cell">
        Rp<?= number_format($c['price_per_day'] ?? 0, 0, ',', '.') ?>
    </td>

    <!-- Status (posisi benar) -->
    <td style="padding:10px;"><?= esc($c['status'] ?? '') ?></td>

    <!-- Color (posisi benar) -->
    <td style="padding:10px;"><?= esc($c['color'] ?? '') ?></td>

    <td style="padding:10px;">
        <a href="<?= base_url('admin/cars/edit/'.$c['id']) ?>" style="margin-right:6px;">Edit</a>
        <a href="<?= base_url('admin/cars/delete/'.$c['id']) ?>" style="color:#d9534f;">Delete</a>
    </td>
</tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div style="text-align:center;padding:40px;color:#666;">
            <p style="font-size:18px;">No cars found.</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>