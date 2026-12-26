<!DOCTYPE html>
<html>
<head>
    <title>Admin | Exam Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(180deg,#1e3c72,#2a5298);
            min-height: 100vh;
            color: white;
        }

        .sidebar h5 {
            margin: 20px 0;
            text-align: center;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 14px 18px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* PRINT ONLY TABLE */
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
    </style>
</head>

<body>

<div class="container-fluid">
<div class="row"> <!-- ✅ ROW START -->

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar p-0">
        <h5 class="py-4">🎓 ADMIN PANEL</h5>

        <a href="<?= base_url('admin/dashboard') ?>">🏠 Dashboard</a>
        <a href="<?= base_url('admin/add-teacher') ?>">➕ Add Teacher</a>
        <a href="<?= base_url('admin/manage-teachers') ?>">🛠 Manage Teachers</a>
        <a href="<?= base_url('admin/students_reports') ?>">🎓 Students Reports</a>
        <a href="<?= base_url('admin/view-teachers') ?>">👨‍🏫 Teachers Reports</a>
        <a href="<?= base_url('admin/exam_reports') ?>">📝 Exams Reports</a>
        <a href="<?= base_url('admin/result_reports') ?>">📊 Results Reports</a>
        <a href="<?= base_url('logout') ?>">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 p-4">

        <h3 class="text-center mb-4">📋 Exam Reports</h3>

        <div class="text-end mb-3">
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Print Table
            </button>
        </div>

        <div id="printTable">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Exam Title</th>
                        <th>Teacher Name</th>
                        <th>Total Marks</th>
                        <th>Duration</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($exams)): ?>
                    <?php $i=1; foreach($exams as $e): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= esc($e['title']) ?></td>
                        <td><?= esc($e['teacher_name']) ?></td>
                        <td><?= $e['total_marks'] ?></td>
                        <td><?= $e['duration'] ?> min</td>
                        <td><?= date('d-m-Y', strtotime($e['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-danger">
                            No exams found
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>
</div>

</body>
</html>
