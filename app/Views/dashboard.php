<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<h2>Dashboard</h2>

<div class="row">
    <div class="col-md-3">
        <div class="card shadow">
            <div class="card-body">
                <h5>Total Employees</h5>
                <h3><?= esc($totalEmployees) ?></h3>
            </div>
        </div>
    </div>
 <div class="col-md-3">
        <div class="card shadow">
            <div class="card-body">
                <h5>Total Users</h5>
                <h3><?= esc($totalUsers) ?></h3>
            </div>
        </div>
    </div>
     <div class="col-md-3">
        <div class="card shadow">
            <div class="card-body">
                <h5>Pending Project </h5>
                <h3>100</h3>
            </div>
        </div>
    </div>

    
    <div class="col-md-3">
        <div class="card shadow">
            <div class="card-body">
                <h5>Total Project</h5>
                <h3>25</h3>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>