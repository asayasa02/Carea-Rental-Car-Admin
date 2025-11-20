<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="header">
    <h2>Dashboard</h2>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3><?= $total_cars ?></h3>
        <p>Total Cars</p>
    </div>
    <div class="stat-card">
        <h3><?= $available_cars ?></h3>
        <p>Available Cars</p>
    </div>
    <div class="stat-card">
        <h3><?= $rented_cars ?></h3>
        <p>Currently Rented</p>
    </div>
    <div class="stat-card">
        <h3><?= $maintenance_cars ?></h3>
        <p>In Maintenance</p>
    </div>
    <div class="stat-card">
        <h3><?= $total_users ?></h3>
        <p>Total Customers</p>
    </div>
    <div class="stat-card">
        <h3><?= $active_rentals ?></h3>
        <p>Active Rentals</p>
    </div>
    <div class="stat-card">
        <h3><?= $completed_rentals ?></h3>
        <p>Completed Rentals</p>
    </div>
    <div class="stat-card">
        <h3><?= $overdue_rentals ?></h3>
        <p>Overdue Rentals</p>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h3 style="margin-bottom: 15px;">Revenue Overview</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div>
            <p style="color: #666; margin-bottom: 5px;">Total Revenue</p>
            <h2 style="color: #1a1a1a; margin: 0;">Rp<?= number_format($total_revenue, 0, ',', '.') ?></h2>
        </div>
        <div>
            <p style="color: #666; margin-bottom: 5px;">This Month Revenue</p>
            <h2 style="color: #1a1a1a; margin: 0;">Rp<?= number_format($monthly_revenue, 0, ',', '.') ?></h2>
        </div>
    </div>
</div>
<div class="card" style="margin-top: 20px;">
    <h3>Quick Actions</h3>
    <div style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">
        <a href="/admin/cars/create" class="btn btn-primary">Add New Car</a>
        <a href="/admin/users/create" class="btn btn-primary">Add New Customer</a>
        <a href="/admin/rentals/create" class="btn btn-primary">Create Rental</a>
        <a href="/admin/tracker" class="btn btn-primary">View Tracker</a>
    </div>
</div>
<?= $this->endSection() ?>