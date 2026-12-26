<!DOCTYPE html>
<html>
<head>
    <title>Manage Teachers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f5f7ff; }
        .sidebar {
            background: linear-gradient(180deg,#1e3c72,#2a5298);
            min-height:100vh;
            color:white;
        }
        .sidebar h5 { font-weight:600; letter-spacing:1px; }
        .sidebar a { color:white; display:block; padding:14px 18px; text-decoration:none; transition:0.3s; }
        .sidebar a:hover { background:rgba(255,255,255,0.2); padding-left:25px; }
        .card-table {
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            background:white;
            padding:20px;
        }
        .btn-edit { background:#ffb74d; color:white; }
        .btn-edit:hover { background:#ffa726; color:white; }
        .btn-delete { background:#e57373; color:white; }
        .btn-delete:hover { background:#f44336; color:white; }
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

    <h3 class="mb-4">Manage Teachers 🛠</h3>

    <!-- Flash Messages -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card card-table">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if(!empty($teachers)): ?>
                <?php foreach($teachers as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= $t['name'] ?></td>
                        <td><?= $t['email'] ?></td>
                        <td>
                            <a href="<?= base_url('admin/edit-teacher/'.$t['id']) ?>" class="btn btn-sm btn-edit">Edit</a>
                            <a href="<?= base_url('admin/delete-teacher/'.$t['id']) ?>" 
                               onclick="return confirm('Are you sure to delete this teacher?')"
                               class="btn btn-sm btn-delete">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No Teachers Found</td>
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
