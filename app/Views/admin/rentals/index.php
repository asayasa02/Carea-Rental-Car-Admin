<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Manage Rentals</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card" style="padding:16px;">
    <!-- toolbar: search + create -->
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:12px;">
        <form method="get" action="<?= base_url('admin/rentals') ?>" style="flex:1;display:flex;gap:0;">
            <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Search rentals (car, user, plate)" style="flex:1;padding:8px 10px;border:1px solid #dcdcdc;border-radius:6px 0 0 6px;">
            <button type="submit" style="padding:8px 12px;border:1px solid #3070d3;background:#3070d3;color:#fff;border-radius:0 6px 6px 0;cursor:pointer">Search</button>
            <?php if (!empty($q)): ?>
                <a href="<?= base_url('admin/rentals') ?>" style="margin-left:8px;align-self:center;color:#666;text-decoration:underline;">Clear</a>
            <?php endif; ?>
        </form>

        <a href="<?= base_url('admin/rentals/create') ?>" class="btn btn-primary" style="padding:8px 12px;background:#28a745;color:#fff;border-radius:6px;text-decoration:none;">Create New Rental</a>
    </div>

    <!-- car summary badges (placed directly under search) -->
    <?php if (!empty($rentals)): 
        // build unique cars from rentals
        $cars = [];
        foreach ($rentals as $r) {
            $key = $r['license_plate'] ?? ($r['car_id'] ?? $r['id']);
            if (! isset($cars[$key])) $cars[$key] = $r;
        }
    ?>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
        <?php foreach ($cars as $car): ?>
            <div style="border:1px solid #eef0f2;padding:8px 10px;border-radius:8px;background:#fbfcfd;min-width:160px;">
                <div style="font-weight:600; font-size:14px;"><?= esc(($car['brand'] ?? '') . ' ' . ($car['model'] ?? '')) ?></div>
                <div style="font-size:12px;color:#666;"><?= esc($car['license_plate'] ?? '—') ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- rentals table / placeholder -->
    <?php if (!empty($rentals)): ?>
    <div style="overflow:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f6f8fa;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">ID</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Car</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">License Plate</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">User</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Rental Date</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Expected Return</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Return Date</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Total Price</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Status</th>
                    <th style="padding:10px;border-bottom:1px solid #e8e8e8;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rentals as $rental): ?>
                <tr>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;"><?= $rental['id'] ?></td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;"><?= esc($rental['brand'] ?? '') ?> <?= esc($rental['model'] ?? '') ?></td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;"><?= esc($rental['license_plate'] ?? '') ?></td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;"><?= esc($rental['user_name'] ?? '') ?></td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;"><?= isset($rental['rental_date']) ? date('Y-m-d', strtotime($rental['rental_date'])) : '-' ?></td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;"><?= isset($rental['expected_return_date']) ? date('Y-m-d', strtotime($rental['expected_return_date'])) : '-' ?></td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;" class="return-date-cell"><?= !empty($rental['return_date']) ? date('Y-m-d', strtotime($rental['return_date'])) : '-' ?></td>
<td style="padding:10px;border-bottom:1px solid #f0f0f0;" class="price-cell">
    Rp<?= number_format($rental['total_price'] ?? 0, 0, ',', '.') ?>
</td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;">
                        <span class="status-badge" style="padding:4px 8px;border-radius:12px;background:<?= ($rental['status'] ?? '') === 'active' ? '#d1e7dd' : '#e8e8e8' ?>;color:#000;font-size:12px;">
                            <?= ucfirst($rental['status'] ?? '—') ?>
                        </span>
                    </td>
                    <td style="padding:10px;border-bottom:1px solid #f0f0f0;">
                        <?php if (($rental['status'] ?? '') == 'active'): ?>
                            <button class="btn-return" data-id="<?= $rental['id'] ?>" style="background:#28a745;color:#fff;padding:6px 12px;border:none;border-radius:6px;cursor:pointer;font-size:13px;">Return</button>
                        <?php else: ?>
                            <button style="background:#6c757d;color:#fff;padding:6px 12px;border:none;border-radius:6px;font-size:13px;opacity:0.6;" disabled>Returned</button>
                        <?php endif; ?>
                        <a href="<?= base_url('admin/rentals/receipt/' . $rental['id']) ?>" style="background:#17a2b8;color:#fff;padding:6px 12px;border-radius:6px;text-decoration:none;font-size:13px;margin-left:4px;display:inline-block;" target="_blank">Receipt</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div style="text-align:center;padding:40px;color:#666;">
            <p style="font-size:18px;">No rentals found.</p>
            <p>Create your first rental by clicking the button above.</p>
        </div>
    <?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script loaded');
    
    const buttons = document.querySelectorAll('.btn-return');
    console.log('Found buttons:', buttons.length);
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const rentalId = this.getAttribute('data-id');
            console.log('Rental ID:', rentalId);
            
            const row = this.closest('tr');
            
            if(confirm('Apakah Anda yakin ingin mengembalikan rental ini?')) {
                const originalText = this.innerHTML;
                this.disabled = true;
                this.style.opacity = '0.7';
                this.innerHTML = 'Processing...';
                
                // PERBAIKAN: Pastikan URL sudah benar dengan /admin/
                const url = '<?= base_url('admin/rentals/process-return') ?>/' + rentalId;
                console.log('Fetch URL:', url);
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('HTTP error! status: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    
                    if(data.success) {
                        const statusBadge = row.querySelector('.status-badge');
                        if(statusBadge) {
                            statusBadge.textContent = 'Completed';
                            statusBadge.style.background = '#e8e8e8';
                        }
                        
                        const returnDateCell = row.querySelector('.return-date-cell');
                        if(returnDateCell) {
                            returnDateCell.textContent = data.return_date;
                        }
                        
                        const priceCell = row.querySelector('.price-cell');
                        if(priceCell && data.total_price) {
                            priceCell.textContent = 'Rp' + data.total_price;
                        }
                        
                        this.style.background = '#6c757d';
                        this.style.opacity = '0.6';
                        this.disabled = true;
                        this.innerHTML = 'Returned';
                        
                        alert(data.message);
                        
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                        
                    } else {
                        alert('Error: ' + data.message);
                        this.disabled = false;
                        this.style.opacity = '1';
                        this.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                    this.disabled = false;
                    this.style.opacity = '1';
                    this.innerHTML = originalText;
                });
            }
        });
    });
});
</script>



<?= $this->endSection() ?>