<!DOCTYPE html>
<html>
<head>
    <title>Available Exams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .sidebar {
            width:240px;
            height:100vh;
            position:fixed;
            background:#1e293b;
            color:white;
        }
        .sidebar ul { list-style:none; padding:0; }
        .sidebar ul li a {
            display:block;
            padding:12px 20px;
            color:#cbd5e1;
            text-decoration:none;
        }
        .sidebar ul li a:hover {
            background:#334155;
            color:white;
        }
        .content {
            margin-left:240px;
            padding:20px;
        }
        .sidebar h5 {
            background: #0f172a;
            margin: 0;
            padding: 15px;
            text-align: center;
        }

    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="text-center py-3">Student Panel</h5>
    <ul>
        <li><a href="<?= base_url('student/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('student/available-exams') ?>">Available Exams</a></li>
        <li><a href="#">My Results</a></li>
        <li><a href="<?= base_url('student/logout') ?>">Logout</a></li>
    </ul>
</div>

<div class="content">
    <h4 class="mb-3">📚 Available Exams</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Exam Title</th>
                        <th>Subject</th>
                        <th>Total Marks</th>
                        <th>Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($exams)): $i=1; ?>
                    <?php foreach($exams as $exam): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $exam['title'] ?></td>
                            <td><?= $exam['subject'] ?></td>
                            <td><?= $exam['total_marks'] ?></td>
                            <td><?= $exam['duration'] ?> min</td>
                            <td>
                               <a href="<?= base_url('student/start-exam/'.$exam['id']) ?>" 
   class="btn btn-sm btn-success">
    Start Exam
</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No Exams Available
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
