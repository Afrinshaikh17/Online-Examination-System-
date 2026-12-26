<!DOCTYPE html>
<html>
<head>
    <title>Add Exam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Teacher Panel</span>
    <a href="<?= base_url('teacher-exams') ?>" class="btn btn-light btn-sm">Manage Exams</a>
  </div>
</nav>

<div class="container mt-4">
    <h3>➕ Add Exam</h3>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

   <form method="post" action="<?= site_url('teacher-save-exam') ?>">
    <div class="mb-3">
        <label class="form-label">Exam Title</label>
        <input type="text" name="exam_name" class="form-control" placeholder="Enter Exam Title" required>
    </div>

    <button type="submit" class="btn btn-primary">Save Exam</button>
</form>

</div>

</body>
</html>
