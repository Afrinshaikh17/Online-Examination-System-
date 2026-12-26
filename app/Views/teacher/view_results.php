<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard | Exam Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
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

        /* CARD */
        .card {
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* TABLE */
        .table thead th {
            background: linear-gradient(45deg,#396afc,#2948ff);
            color: white;
        }

        .table tbody tr:hover {
            background: #f1f3f5;
        }

        .status-pass {
            color: green;
            font-weight: 600;
        }

        .status-fail {
            color: red;
            font-weight: 600;
        }

        h3 {
            color: #333;
        }
    </style>
</head>

<body>
<div class="container-fluid h-100">
    <div class="row h-100">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-0">
            <h5>👩‍🏫 Teacher</h5>
            <a href="<?= base_url('teacher/dashboard') ?>">🏠 Dashboard</a>
        <a href="<?= base_url('teacher/add-exam') ?>">➕ Add Exam</a>
        <a href="<?= base_url('teacher/view-exams') ?>">📝 Manage Exams</a>
         <a href="<?= base_url('teacher/view-results-all') ?>">📊 View Results</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4">

            <h3 class="mb-4 text-center">📊 Exam Results</h3>

            <?php if(!empty($results)): ?>
                <div class="card p-3">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Exam Title</th>
                                    <th>Marks Obtained</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach($results as $row): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $row['student_name'] ?></td>
                                        <td><?= $row['exam_title'] ?></td>
                                        <td><?= $row['score'] ?></td>
                                        <td>
    <?php if($row['score'] > 0): ?>
        <span class="btn btn-success btn-sm">PASS</span>
    <?php else: ?>
        <span class="btn btn-danger btn-sm">FAIL</span>
    <?php endif; ?>
</td>


                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No results found for this exam.</div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
