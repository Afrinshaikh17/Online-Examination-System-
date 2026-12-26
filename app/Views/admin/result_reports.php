<!DOCTYPE html>
<html>
<head>
    <title>Admin | Result Reports</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background:#f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(180deg,#1e3c72,#2a5298);
            min-height:100vh;
            color:white;
        }

        .sidebar a {
            color:white;
            display:block;
            padding:14px 18px;
            text-decoration:none;
        }

        .sidebar a:hover {
            background:rgba(255,255,255,0.2);
        }

        .status-pass {
            color: green;
            font-weight: bold;
        }

        .status-fail {
            color: red;
            font-weight: bold;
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
                width:100%;
            }
        }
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

        <h3 class="mb-3 text-center">📊 Result Report</h3>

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
                        <th>Student Name</th>
                        <th>Exam Title</th>
                        <th>Teacher Name</th>
                        <th>Total Marks</th>
                        <th>Score</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if(!empty($results)): ?>
                    <?php $i=1; foreach($results as $row): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['student_name'] ?></td>
                        <td><?= $row['exam_title'] ?></td>
                        <td><?= $row['teacher_name'] ?></td>
                        <td><?= $row['total_marks'] ?></td>
                        <td><?= $row['score'] ?></td>

                        <!-- PASS / FAIL LOGIC -->
                        <td>
    <?php if($row['score'] > 0): ?>
        <span class="btn btn-success btn-sm">PASS</span>
    <?php else: ?>
        <span class="btn btn-danger btn-sm">FAIL</span>
    <?php endif; ?>
</td>

                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No results found</td>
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
