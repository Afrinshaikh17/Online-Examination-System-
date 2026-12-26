<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard | Edit Exam</title>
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
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .card-header {
            background: linear-gradient(120deg,#667eea,#764ba2);
            color: white;
            font-weight: bold;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .btn-primary {
            background: linear-gradient(120deg,#667eea,#764ba2);
            border: none;
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            color: white;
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

                <div class="card-header mb-3 text-center">Edit Exam: <?= $exam['title'] ?></div>

                <form method="post" action="<?= base_url('/teacher/update-exam/'.$exam['id']) ?>">

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?= $exam['title'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" value="<?= $exam['subject'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Total Marks</label>
                        <input type="number" name="total_marks" class="form-control" value="<?= $exam['total_marks'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Duration (minutes)</label>
                        <input type="number" name="duration" class="form-control" value="<?= $exam['duration'] ?>" required>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" class="btn btn-primary">💾 Update Exam</button>
                        <a href="<?= base_url('/teacher/view-exams') ?>" class="btn btn-secondary">⬅ Back</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
