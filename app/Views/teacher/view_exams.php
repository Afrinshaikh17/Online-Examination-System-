<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard | My Exams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }

        /* SIDEBAR */
        .sidebar {
            background: #343a40;
            min-height: 100vh;
            color: #fff;
        }

        .sidebar h5 {
            font-weight: 600;
            letter-spacing: 1px;
            margin: 20px 0;
            text-align: center;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 14px 18px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #495057;
            padding-left: 25px;
        }

        /* TABLE */
        .table thead {
            background: #007bff;
            color: white;
        }

        .table tbody tr:hover {
            background: #f1f3f5;
        }

        .btn-success {
            background: #28a745;
            border: none;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-primary {
            background: #007bff;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: #0069d9;
        }

        .btn-danger {
            background: #dc3545;
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }
    </style>
</head>

<body>
<div class="container-fluid h-100">
    <div class="row h-100">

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

            <h3 class="mb-4">📚 My Exams</h3>

            <a href="<?= base_url('/teacher/add-exam') ?>" class="btn btn-success mb-3">➕ Add New Exam</a>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Title</th>
                            <th>Subject</th>
                            <th>Total Marks</th>
                            <th>Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($exams)): ?>
                            <?php $i = 1; ?>
                            <?php foreach($exams as $exam): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $exam['title'] ?></td>
                                    <td><?= $exam['subject'] ?></td>
                                    <td><?= $exam['total_marks'] ?></td>
                                    <td><?= $exam['duration'] ?> min</td>
                                    <td>
                                        <a href="<?= base_url('teacher/add-question/'.$exam['id']) ?>" class="btn btn-success btn-sm">Questions</a>
                                        <a href="<?= base_url('teacher/edit-exam/'.$exam['id']) ?>" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="<?= base_url('teacher/delete-exam/'.$exam['id']) ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No exams found</td>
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
