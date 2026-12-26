<!DOCTYPE html>
<html>
<head>
    <title>Admin | Student Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg,#fdfbfb,#ebedee);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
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

        /* TABLE */
        .table thead th {
            background: #343a40;
            color: white;
        }

        /* PRINT STYLE */
        @media print {
            .no-print {
                display: none;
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

        <h3 class="text-center mb-3">📋 Student Registration Report</h3>

        <!-- PRINT BUTTON -->
        <div class="text-end mb-2 no-print">
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Print Report
            </button>
        </div>
<div id="printTable">
        <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                
                   <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Mobile No</th>
                    <th>Address</th>
                
                </tr>
            </thead>

            <tbody>
            <?php $i=1; foreach($students as $s): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $s['name'] ?></td>
                    <td><?= $s['email'] ?></td>
                
                <td><?= !empty($s['dob']) ? date('d-m-Y', strtotime($s['dob'])) : '-' ?></td>

                    <td><?= $s['gender'] ?></td>
                    <td><?= $s['mobile'] ?></td>
                    <td><?= $s['address'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
            </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
