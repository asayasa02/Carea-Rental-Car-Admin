<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Car Tracker</h2>
</div>

<div class="card" style="padding:16px;">
    <form method="get" action="<?= base_url('admin/tracker') ?>" style="display:flex;gap:8px;margin-bottom:12px;">
        <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Search tracker (car, user, plate)" style="flex:1;padding:8px;border:1px solid #dcdcdc;border-radius:6px;">
        <button type="submit" style="padding:8px 12px;background:#3070d3;color:#fff;border-radius:6px;border:1px solid #3070d3;">Search</button>
        <?php if (!empty($q)): ?><a href="<?= base_url('admin/tracker') ?>" style="margin-left:8px;color:#666;text-decoration:underline;">Clear</a><?php endif; ?>
    </form>

    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
        <?php foreach ($cars as $car): ?>
            <div style="border:1px solid #eef0f2;padding:12px;border-radius:8px;min-width:180px;background:#fff;">
                <div style="font-weight:600;"><?= esc($car['brand'].' '.$car['model']) ?></div>
                <div style="font-size:12px;color:#666;"><?= esc($car['license_plate'] ?? '—') ?></div>
                <a href="<?= base_url('admin/cars/history/'.$car['id']) ?>" 
   class="btn btn-info" style="padding:6px 12px;">View History</a>
            
            </div>
        <?php endforeach; ?>
    </div>

    <div style="overflow:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f6f8fa;">
                <th style="padding:10px;">ID</th><th style="padding:10px;">Car</th><th style="padding:10px;">User</th><th style="padding:10px;">Rental Date</th><th style="padding:10px;">Return Date</th><th style="padding:10px;">Status</th>
            </tr></thead>
            <tbody>
                <?php foreach ($rentals as $r): ?>
                <tr>
                    <td style="padding:10px;"><?= esc($r['id']) ?></td>
                    <td style="padding:10px;"><?= esc($r['brand'].' '.$r['model']) ?></td>
                    <td style="padding:10px;"><?= esc($r['user_name'] ?? '') ?></td>
                    <td style="padding:10px;"><?= esc($r['rental_date'] ?? '') ?></td>
                    <td style="padding:10px;"><?= esc($r['expected_return_date'] ?? '') ?></td>
                    <td style="padding:10px;"><?= esc($r['status'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>