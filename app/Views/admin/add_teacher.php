<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(120deg,#fdfbfb,#ebedee); }
        .sidebar {
            background: linear-gradient(180deg,#1e3c72,#2a5298);
            min-height:100vh;
            color:white;
        }
        .sidebar h5 { font-weight:600; letter-spacing:1px; }
        .sidebar a { color:white; display:block; padding:14px 18px; text-decoration:none; transition:0.3s; }
        .sidebar a:hover { background:rgba(255,255,255,0.2); padding-left:25px; }
        .form-card {
            border-radius:18px;
            box-shadow:0 8px 20px rgba(0,0,0,0.15);
            padding:30px;
            background:white;
            max-width:500px;
            margin:auto;
        }
        .btn-submit {
            background: linear-gradient(45deg,#ff512f,#dd2476);
            color:white;
            transition:0.3s;
        }
        .btn-submit:hover { background: linear-gradient(45deg,#dd2476,#ff512f); }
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

    <h3 class="mb-4 text-center">➕ Add New Teacher</h3>

    <div class="form-card mt-4">

        <form method="post" action="<?= base_url('admin/save-teacher') ?>">

            <div class="mb-3">
                <label class="form-label">Teacher Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Teacher Name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <div class="d-grid mt-4">
                <button class="btn btn-submit">Add Teacher</button>
            </div>

        </form>

    </div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
