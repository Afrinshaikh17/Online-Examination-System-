<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa; /* subtle light gray background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            background: #343a40; /* dark gray sidebar */
            min-height: 100vh;
            color: #fff;
        }

        .sidebar h5 {
            font-weight:600;
            letter-spacing:1px;
            margin-top: 20px;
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
            background: #495057; /* slightly lighter gray */
            padding-left:25px;
        }

        /* DASHBOARD CARDS */
        .card-box {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            color: #fff;
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .bg-exams { background-color: #007bff; } /* professional blue */
        .bg-results { background-color: #28a745; } /* green for results */
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar p-0">
        <h5 class="text-center py-4">TEACHER PANEL</h5>

        <a href="<?= base_url('teacher/dashboard') ?>">🏠 Dashboard</a>
        <a href="<?= base_url('teacher/add-exam') ?>">➕ Add Exam</a>
        <a href="<?= base_url('teacher/view-exams') ?>">📝 Manage Exams</a>
         <a href="<?= base_url('teacher/view-results-all') ?>">📊 View Results</a>
        <a href="<?= base_url('logout') ?>">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 p-4">
        <h3 class="mb-4">
            Welcome, <span class="text-primary"><?= session('name') ?></span> 👋
        </h3>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card card-box bg-exams">
                    <h6>Total Exams</h6>
                    <h2><?= $totalExams ?? 0 ?></h2>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card card-box bg-results">
                    <h6>Total Results</h6>
                    <h2><?= $totalResults ?? 0 ?></h2>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
