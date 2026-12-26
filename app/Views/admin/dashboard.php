<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg,#fdfbfb,#ebedee);
        }

        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(180deg,#1e3c72,#2a5298);
            min-height:100vh;
            color:white;
        }

        .sidebar h5 {
            font-weight:600;
            letter-spacing:1px;
        }

        .sidebar a {
            color:white;
            display:block;
            padding:14px 18px;
            text-decoration:none;
            font-size:15px;
            transition:0.3s;
        }

        .sidebar a:hover {
            background:rgba(255,255,255,0.2);
            padding-left:25px;
        }

        /* DASHBOARD CARDS */
        .card-box {
            border-radius:18px;
            color:white;
            box-shadow:0 8px 20px rgba(0,0,0,0.15);
            transition:0.3s;
        }

        .card-box:hover {
            transform:translateY(-5px);
        }

        .bg-teacher { background: linear-gradient(45deg,#ff512f,#dd2476); }
        .bg-student { background: linear-gradient(45deg,#11998e,#38ef7d); }
        .bg-exam    { background: linear-gradient(45deg,#396afc,#2948ff); }
        .bg-result  { background: linear-gradient(45deg,#f7971e,#ffd200); }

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

    <h3 class="mb-4">
        Welcome, <span class="text-primary"><?= session('name') ?></span> 👋
    </h3>

    <!-- DASHBOARD COUNTS -->
    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card card-box bg-teacher p-4">
                <h6>Total Teachers</h6>
                <h2><?= $teacherCount ?? 5 ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-box bg-student p-4">
                <h6>Total Students</h6>
                <h2><?= $studentCount ?? 10 ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-box bg-exam p-4">
                <h6>Total Exams</h6>
                <h2><?= $examCount ?? 10 ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-box bg-result p-4">
                <h6>Total Results</h6>
                <h2><?= $resultCount ?? 10 ?></h2>
            </div>
        </div>

    </div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
