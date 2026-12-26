<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .sidebar {
            width:240px;
            height:100vh;
            position:fixed;
            background:#1e293b;
             background: #1e293b;
            color:white;
        }
        .sidebar ul { list-style:none; padding:0; }
        .sidebar ul li a {
            display:block;
            padding:12px 20px;
            color:#cbd5e1;
            text-decoration:none;
        }
        .sidebar ul li a:hover {
            background:#334155;
            color:white;
        }
        .content {
            margin-left:240px;
            padding:20px;
        }
        .sidebar h5 {
            background: #0f172a;
            margin: 0;
            padding: 15px;
            text-align: center;
        }

    </style>
</head>
<body>
<?php if(!session('student_logged_in')): ?>
    <?php return redirect()->to('student/login'); ?>
<?php endif; ?>

<div class="sidebar">
    <h5 class="text-center py-3">Student Panel</h5>
    <ul>
        <li><a href="<?= base_url('student/dashboard') ?>">🏠 Dashboard</a></li>
<li><a href="<?= base_url('student/available-exams') ?>">📝 Available Exams</a></li>
        <li><a href="<?= base_url('student/my-results') ?>">
    📄 My Results
</a></li>
        <li><a href="<?= base_url('student/logout') ?>">Logout</a></li>
    </ul>
</div>

<div class="content">
    <h3>Welcome, <?= session('student_name') ?></h3>
    <p class="text-muted">Student Dashboard</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Exams</h6>
                <h3>0</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Attempted Exams</h6>
                <h3>0</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Results</h6>
                <h3>0</h3>
            </div>
        </div>
    </div>
</div>

</body>
</html>
