<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard | Add Question</title>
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
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: linear-gradient(45deg,#396afc,#2948ff);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg,#2948ff,#396afc);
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
            <a href="<?= base_url('teacher/exams') ?>">📚 My Exams</a>
            <a href="<?= base_url('logout') ?>">🚪 Logout</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 d-flex justify-content-center align-items-start" style="padding-top:50px;">

            <div class="card p-4 col-md-8">

                <h3 class="mb-4 text-center">➕ Add MCQ Question</h3>

                



<div class="container mt-5">
    <h3>Add Questions for Exam: <?= isset($exam['title']) ? $exam['title'] : 'Unknown Exam' ?></h3>
<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('errors')): ?>
<div class="alert alert-danger">
    <ul>
    <?php foreach(session()->getFlashdata('errors') as $err): ?>
        <li><?= $err ?></li>
    <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="post" action="<?= base_url('teacher/save-question') ?>">
    <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">

    <div class="mb-3">
        <label>Question</label>
        <textarea name="question" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Option A</label>
        <input type="text" name="option_a" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Option B</label>
        <input type="text" name="option_b" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Option C</label>
        <input type="text" name="option_c" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Option D</label>
        <input type="text" name="option_d" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Answer (A/B/C/D)</label>
        <input type="text" name="answer" class="form-control" required maxlength="1">
    </div>

    <button type="submit" class="btn btn-success">Add Question</button>

  <a href="<?= base_url('teacher/dashboard') ?>" class="btn btn-primary flex-fill">
            🏠 Save
        </a>


<hr>
<h4>Existing Questions</h4>
<ul>
    <?php if(!empty($questions)): ?>
        <?php foreach($questions as $q): ?>
            <li><?= $q['question'] ?> (Answer: <?= $q['answer'] ?>)</li>
        <?php endforeach; ?>
    <?php else: ?>
        <li>No questions added yet.</li>
    <?php endif; ?>
</ul>

    
</body>
</html>


        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
