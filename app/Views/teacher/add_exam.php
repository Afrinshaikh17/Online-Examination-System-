<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard | Add Exam</title>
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

        /* CARD */
        .card {
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: linear-gradient(45deg,#396afc,#2948ff);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg,#2948ff,#396afc);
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
            <a href="<?= base_url('teacher/exams') ?>">📚 My Exams</a>
            <a href="<?= base_url('logout') ?>">🚪 Logout</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 d-flex justify-content-center align-items-start" style="padding-top:50px;">

            <div class="card p-4 col-md-6">

                <h3 class="mb-4 text-center">➕ Add New Exam</h3>

                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('teacher/save-exam') ?>">

                    <div class="mb-3">
                        <label class="form-label">Exam Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Marks</label>
                        <input type="number" name="total_marks" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" name="duration" class="form-control" required>
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary btn-lg">💾 Save Exam</button>
                    </div>
<!-- Dashboard Button -->
                  

                </form>
                
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
