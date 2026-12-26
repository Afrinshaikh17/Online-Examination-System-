<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .sidebar {
            background:#212529;
            min-height:100vh;
            color:white;
        }
        .sidebar a {
            color:white;
            display:block;
            padding:12px 15px;
            text-decoration:none;
        }
        .sidebar a:hover {
            background:#343a40;
        }
        .dropdown-menu {
            background:#343a40;
            border:none;
        }
        .dropdown-menu a {
            color:white;
        }
        .dropdown-menu a:hover {
            background:#495057;
        }
        .card-box {
            border-radius:15px;
            color:white;
        }
    </style>
</head>
<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar p-0">
    <h5 class="text-center py-3">ADMIN PANEL</h5>

    <a href="<?= base_url('admin_dashboard') ?>">🏠 Dashboard</a>


    <!-- COURSES -->


    <!-- TEACHERS -->
    <div class="dropdown">
        <a class="dropdown-toggle" data-bs-toggle="dropdown">👩‍🏫 Teachers</a>
        <div class="dropdown-menu w-100">
            <a class="dropdown-item" href="<?= base_url('admin-teachers') ?>">Manage Teachers</a>
            <a class="dropdown-item" href="<?= base_url('admin-teachers-add') ?>">Add Teacher</a>
        </div>
    </div>


             <a href="<?= base_url('admin-teachers') ?>">🎓View Students</a>

    <a href="<?= base_url('admin/teacher-report') ?>">👩‍🏫View Teachers</a>

    <a href="<?= base_url('login') ?>">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="col-md-10 p-4">
    <h3>Welcome Admin</h3>

    <!-- COUNTS -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card card-box bg-primary p-3">
                <h5>Total Courses</h5>
                <h2><?= $courseCount ?? 0 ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg-success p-3">
                <h5>Total Subjects</h5>
                <h2><?= $subjectCount ?? 0 ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg-warning p-3">
                <h5>Total Teachers</h5>
                <h2><?= $teacherCount ?? 0 ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg-danger p-3">
                <h5>Total Students</h5>
                <h2><?= $studentCount ?? 0 ?></h2>
            </div>
        </div>
    </div>

    <!-- REPORTS -->
    <h4 class="mt-5">📊 Reports</h4>
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h6>Student Report</h6>
                <a href="<?= base_url('admin-students') ?>" class="btn btn-sm btn-primary">View</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h6>Teacher Report</h6>
                <a href="<?= base_url('admin-teachers') ?>" class="btn btn-sm btn-success">View</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h6>Course Report</h6>
                <a href="<?= base_url('admin-course-report') ?>" class="btn btn-sm btn-warning">View</a>
            </div>
        </div>
    </div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
