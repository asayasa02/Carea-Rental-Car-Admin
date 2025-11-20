<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header"><h2>Manage Users</h2></div>

<div class="card" style="padding:16px;">
    <div style="display:flex;gap:12px;align-items:center;margin-bottom:12px;">
        <form method="get" action="<?= base_url('admin/users') ?>" style="flex:1;display:flex;gap:0;">
            <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Search users (name, email, phone)" style="flex:1;padding:8px;border:1px solid #dcdcdc;border-radius:6px 0 0 6px;">
            <button type="submit" style="padding:8px 12px;background:#3070d3;color:#fff;border-radius:0 6px 6px 0;border:1px solid #3070d3;">Search</button>
            <?php if (!empty($q)): ?><a href="<?= base_url('admin/users') ?>" style="margin-left:8px;color:#666;text-decoration:underline;">Clear</a><?php endif; ?>
        </form>
        <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary" style="padding:8px 12px;background:#28a745;color:#fff;border-radius:6px;text-decoration:none;">Add User</a>
    </div>

    <?php if (!empty($users)): ?>
<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
    <?php foreach ($users as $u): ?>
        <div style="border:1px solid #eef0f2;padding:10px;border-radius:8px;background:#fff;min-width:200px;">
            <div style="font-weight:600;"><?= esc($u['name']) ?></div>
            <div style="font-size:12px;color:#666;"><?= esc($u['email']) ?></div>
            <div style="font-size:12px;color:#444;margin-top:6px;">Phone: <?= esc($u['phone'] ?? '—') ?></div>
            <div style="font-size:12px;color:#444;">Address: <?= esc($u['address'] ?? '—') ?></div> <!-- DITAMBAHKAN -->
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
    

    <?php if (!empty($users)): ?>
    <div style="overflow:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f6f8fa;text-align:left;">
                <th style="padding:10px;">ID</th><th style="padding:10px;">Name</th><th style="padding:10px;">Email</th><th style="padding:10px;">Phone</th><th style="padding:10px;">Address</th><th style="padding:10px;">Actions</th>
            </tr></thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td style="padding:10px;"><?= esc($user['id']) ?></td>
                    <td style="padding:10px;"><?= esc($user['name']) ?></td>
                    <td style="padding:10px;"><?= esc($user['email']) ?></td>
                    <td style="padding:10px;"><?= esc($user['phone'] ?? '') ?></td>
                    <td style="padding:10px;"><?= esc($user['address'] ?? '—') ?></td>
                    
                    <td style="padding:10px;">
                        <a href="<?= base_url('admin/users/edit/'.$user['id']) ?>">Edit</a>
                        <a href="<?= base_url('admin/users/delete/'.$user['id']) ?>" style="color:#d9534f;margin-left:8px;">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div style="text-align:center;padding:40px;color:#666;">
            <p style="font-size:18px;">No users found.</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>