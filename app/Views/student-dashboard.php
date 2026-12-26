
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/student-dashboard.css') ?>">
</head>
<body>
<?php $student = session()->get('student'); ?>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">🎓 Student Dashboard</span>
        <a href="<?= base_url('student-logout') ?>" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>
<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar p-0">
        <div class="profile-box text-center">
           <img src="<?= base_url('uploads/'.$student['photo']) ?>">
            <h6><?= $student['name'] ?></h6>
            <small><?= $student['email'] ?></small>
        </div>

        <a class="active">🏠 Dashboard</a>
        <a>📝 Exams</a>
        <a>📊 Results</a>
        <a href="<?= base_url('logout') ?>">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 content-area">
        <h4 class="mb-4">Student Dashboard</h4>

        <!-- EXAMS TABLE -->
        <div class="card mb-4">
            <div class="card-header">My Exams</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Exam Name</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>PHP Test</td>
                            <td>10-03-2025</td>
                            <td><span class="badge bg-success">Completed</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>DBMS</td>
                            <td>15-03-2025</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RESULTS TABLE -->
        <div class="card">
            <div class="card-header">My Results</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Exam</th>
                            <th>Marks</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>PHP Test</td>
                            <td>78</td>
                            <td><span class="badge bg-success">Pass</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>DBMS</td>
                            <td>35</td>
                            <td><span class="badge bg-danger">Fail</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
</div>

</body>
</html>
<style>
    body {
    background: #eef5f9;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    background: #244a5f;
    min-height: 100vh;
    color: #fff;
}

.profile-box {
    padding: 20px;
    border-bottom: 1px solid rgba(255,255,255,.2);
}

.profile-box img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #fff;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #fff;
    text-decoration: none;
}

.sidebar a:hover,
.sidebar a.active {
    background: #1d3b4c;
}

.content-area {
    padding: 30px;
}

.card {
    border-radius: 12px;
}

</style>