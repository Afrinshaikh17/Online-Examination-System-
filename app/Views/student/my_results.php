<!DOCTYPE html>
<html>
<head>
    <title>My Results | Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            margin: 0;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1e293b;
            color: white;
        }

        .sidebar h5 {
            background: #0f172a;
            margin: 0;
            padding: 15px;
            text-align: center;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li a {
            display: block;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #334155;
            color: #fff;
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .table-wrapper {
            max-width: 850px; /* 👈 table choti */
            margin: auto;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h5>Student Panel</h5>
    <ul>
        <li><a href="<?= base_url('student/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('student/available-exams') ?>">Available Exams</a></li>
        <li><a href="<?= base_url('student/my-results') ?>" class="active">My Results</a></li>
        <li><a href="<?= base_url('student/logout') ?>">Logout</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="table-wrapper">
        <h4 class="mb-4 text-center">📊 My Results</h4>

        <table class="table table-bordered table-striped shadow-sm text-center">
            <thead class="table-primary">
                <tr>
                    <th>Srno.</th>
                    <th>Exam</th>
                    <th>Score</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php $i=1; foreach($results as $r): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $r['title'] ?></td>
                    <td><?= $r['score'] ?></td>
                    <td><?= date('d-m-Y', strtotime($r['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
