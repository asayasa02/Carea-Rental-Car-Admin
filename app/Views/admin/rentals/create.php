<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Create New Rental</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger"><?= is_array(session()->getFlashdata('errors')) ? implode('<br>', session()->getFlashdata('errors')) : session()->getFlashdata('errors') ?></div>
<?php endif; ?>

<div class="card">
   <form method="POST" action="<?= base_url('admin/rentals/create') ?>">
    <?= csrf_field() ?>

        <div class="form-group">
            <label>Car</label>
            <select name="car_id" required>
                <?php if (!empty($cars)): foreach ($cars as $car): ?>
                    <option value="<?= esc($car['id']) ?>" data-price="<?= esc($car['price_per_day'] ?? 0) ?>">
                        <?= esc($car['brand'].' '.$car['model']) ?> <?= !empty($car['license_plate']) ? ' — '.esc($car['license_plate']) : '' ?>
                    </option>
                <?php endforeach; else: ?>
                    <option value="">No cars available</option>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label>User</label>
            <select name="user_id" required>
                <?php if (!empty($users)): foreach ($users as $user): ?>
                    <option value="<?= esc($user['id']) ?>"><?= esc($user['name']) ?></option>
                <?php endforeach; else: ?>
                    <option value="">No users available</option>
                <?php endif; ?>
            </select>
            <?php if (empty($users)): ?>
                <p style="color:#dc3545;font-size:12px;margin-top:5px;">Please add users first before creating a rental.</p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Rental Date</label>
            <input type="date" name="rental_date" id="rental_date" value="<?= old('rental_date', date('Y-m-d')) ?>" required>
        </div>

        <div class="form-group">
            <label>Expected Return Date</label>
            <input type="date" name="expected_return_date" id="expected_return_date" value="<?= old('expected_return_date') ?>" required>
        </div>

        <!-- HAPUS field Return Date ini karena untuk rental baru ga perlu! -->

        <div class="form-group">
            <label>Total Price (Rp)</label>
            <input type="number" step="0.01" name="total_price" id="total_price" value="<?= old('total_price') ?>" placeholder="Auto-calculated" required>
            <input type="text" id="total_price_formatted" readonly style="border:none;background:transparent;margin-top:6px;font-weight:600;">
        </div>

        <!-- HAPUS field Status juga, default active aja -->

        <button type="submit" class="btn btn-primary">Create Rental</button>
        <a href="<?= base_url('admin/rentals') ?>" class="btn btn-danger">Cancel</a>
    </form>
</div>

<script>
function daysBetween(a,b){
  if(!a||!b) return 1;
  const d1=new Date(a), d2=new Date(b);
  const diff=Math.ceil((d2-d1)/(1000*60*60*24));
  return Math.max(1, diff);
}

function formatIDR(v){
  if (isNaN(v)) v = 0;
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(v);
}

const carSel = document.querySelector('select[name="car_id"]');
const rentDate = document.getElementById('rental_date');
const expDate = document.getElementById('expected_return_date');
const totalInput = document.getElementById('total_price');
const totalFormatted = document.getElementById('total_price_formatted');

function calcTotal(){
  if(!carSel || !rentDate || !expDate || !totalInput || !totalFormatted) return;
  const price = parseFloat(carSel.selectedOptions[0].dataset.price || 0);
  const d = daysBetween(rentDate.value, expDate.value);
  const value = price * d;
  totalInput.value = value.toFixed(2);
  totalFormatted.value = formatIDR(value);
}

if (totalInput) {
  totalInput.addEventListener('input', () => {
    const v = parseFloat(totalInput.value || 0);
    totalFormatted.value = formatIDR(v);
  });
}

if (carSel) carSel.addEventListener('change', calcTotal);
if (rentDate) rentDate.addEventListener('change', calcTotal);
if (expDate) expDate.addEventListener('change', calcTotal);

document.addEventListener('DOMContentLoaded', calcTotal);
</script>

<?= $this->endSection() ?>