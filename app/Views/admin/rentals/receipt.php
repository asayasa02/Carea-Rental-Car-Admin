<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<style>
/* Style Receipt */
#receipt-area {
    max-width: 700px;
    margin: 24px auto;
    padding: 24px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background: #fff;
    font-family: Arial, sans-serif;
}

#receipt-area h3 {
    margin: 0 0 16px 0;
    font-weight: bold;
    border-bottom: 1px solid #eee;
    padding-bottom: 8px;
}

.receipt-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
}

.receipt-section {
    margin: 16px 0;
}

.receipt-label {
    font-weight: bold;
    display: block;
    margin-bottom: 4px;
}

.print-btn {
    padding: 10px 16px;
    border-radius: 6px;
    background: #007bff;
    color: #fff;
    border: none;
    cursor: pointer;
}

/* ---------------- PRINT MODE ---------------- */
@media print {

    /* SEMUA DISEMBUNYIKAN DULU */
    body * {
        visibility: hidden !important;
    }

    /* TAMPILKAN HANYA RECEIPT */
    #receipt-area, #receipt-area * {
        visibility: visible !important;
    }

    /* POSISI DI PINGGIR KERTAS */
    #receipt-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 16px;
        border: none;
    }

    /* Hilangkan tombol */
    .print-btn {
        display: none !important;
    }
}

</style>

<div id="receipt-area">
    <h3>Rental Receipt</h3>

    <div class="receipt-row">
        <div>
            <div><strong>Transaction ID:</strong> <?= esc($rental['id']) ?></div>
            <div><strong>Date:</strong> <?= esc($rental['rental_date']) ?></div>
        </div>
        <div style="text-align:right;">
            <strong>Customer:</strong><br>
            <?= esc($rental['user_name']) ?><br>
            <?= esc($rental['user_phone'] ?? '') ?>
        </div>
    </div>

    <div class="receipt-section">
        <span class="receipt-label">Car</span>
        <?= esc($rental['brand'] . ' ' . $rental['model']) ?> — <?= esc($rental['license_plate']) ?>
    </div>

    <div class="receipt-section">
        <div class="receipt-row">
            <div><strong>Rental Date</strong><br><?= esc($rental['rental_date']) ?></div>
            <div><strong>Expected Return</strong><br><?= esc($rental['expected_return_date']) ?></div>
            <div><strong>Days</strong><br><?= esc($rental['days'] ?? 1) ?></div>
        </div>
    </div>

    <div class="receipt-section">
        <?php
            $price = (float) ($rental['price_per_day'] ?? 0);
            $total = (float) ($rental['total_price'] ?? ($price * ($rental['days'] ?? 1)));
            $fmtPrice = 'Rp ' . number_format($price, 2, ',', '.');
            $fmtTotal = 'Rp ' . number_format($total, 2, ',', '.');
        ?>
        <div><strong>Price / day:</strong> <?= $fmtPrice ?></div>
        <div><strong>Total Price:</strong> <?= $fmtTotal ?></div>
        <div><strong>Return Date:</strong> <?= esc($rental['returned_at'] ?? 'Not returned') ?></div>
        <div><strong>Status:</strong> <?= esc($rental['status'] ?? '—') ?></div>
    </div>

    <div style="margin-top: 24px;">
        <button onclick="window.print()" class="print-btn">Print Receipt</button>
    </div>
</div>

<?= $this->endSection() ?>