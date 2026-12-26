<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Teacher Panel</span>
    <a href="<?= base_url('teacher_exam_add') ?>" class="btn btn-light btn-sm">Add Exam</a>
  </div>
</nav>

<div class="container mt-4">
    <h3>📝 Manage Exams</h3>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Exam Title</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tbody>
<?php if(!empty($exams)): ?>
    <?php $sr = 1; ?>
    <?php foreach($exams as $exam): ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><?= esc($exam['exam_name']) ?></td>
            <td>
                <a href="<?= base_url('teacher-add-question/'.$exam['id']) ?>" 
                   class="btn btn-primary btn-sm">
                   Add Questions
                </a>

                <a href="<?= base_url('teacher-exam-delete/'.$exam['id']) ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this exam?')">
                   Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="3">No exams found.</td>
    </tr>
<?php endif; ?>
</tbody>

    </table>
</div>

</body>
</html>
