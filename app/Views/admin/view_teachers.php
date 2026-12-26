<!DOCTYPE html>
<html>
<head>
    <title>View Teachers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f5f7ff; }
        @media print {
    body * {
        visibility: hidden;
    }

    #printTable, #printTable * {
        visibility: visible;
    }

    #printTable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}

        .sidebar {
            background: linear-gradient(180deg,#1e3c72,#2a5298);
            min-height:100vh;
            color:white;
        }
        .sidebar h5 { font-weight:600; letter-spacing:1px; }
        .sidebar a { color:white; display:block; padding:14px 18px; text-decoration:none; transition:0.3s; }
        .sidebar a:hover { background:rgba(255,255,255,0.2); padding-left:25px; }
        .card-table { border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar p-0">
    <h5 class="text-center py-4">🎓 ADMIN PANEL</h5>

    <a href="<?= base_url('admin/dashboard') ?>">🏠 Dashboard</a>

    <!-- Teacher Management -->
    <a href="<?= base_url('admin/add-teacher') ?>">➕ Add Teacher</a>
    <a href="<?= base_url('admin/manage-teachers') ?>">🛠 Manage Teachers</a>

    <!-- Students -->
    <a href="<?= base_url('admin/students_reports') ?>">🎓Students Reports</a>

 <a href="<?= base_url('admin/view-teachers') ?>">➕ Teachers Reports</a>
    <!-- Exams / Results -->
    <a href="<?= base_url('admin/exam_reports') ?>">📝 Exams Reports</a>
    <a href="<?= base_url('admin/result_reports') ?>">📊 Results Reports</a>

    <!-- Logout -->
    <a href="<?= base_url('logout') ?>">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="col-md-10 p-4">

    <h3 class="mb-4">All Teachers 👩‍🏫</h3>
     <div class="text-end mb-2 no-print">
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Print Report
            </button>
        </div>

<div id="printTable">
    <table class="table table-striped table-hover card-table">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                
            </tr>
        </thead>
        <tbody>
<tbody>
<?php if(!empty($teachers)): ?>
    <?php $i = 1; foreach($teachers as $t): ?>
        <tr>
            <td><?= $i++ ?></td> <!-- Serial number -->
            <td><?= $t['name'] ?></td>
            <td><?= $t['email'] ?></td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="3" class="text-center">No Teachers Found</td>
    </tr>
<?php endif; ?>
</tbody>

    </table>
        </div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
