<!DOCTYPE html>
<html>
<head>
<title>Add Subject</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>➕ Add Subject</h3>

<form method="post" action="<?= base_url('admin-subject-save') ?>">

<select name="course_id" class="form-control mb-3" required>
<option value="">Select Course</option>
<?php foreach($courses as $c): ?>
<option value="<?= $c['id'] ?>"><?= $c['course_name'] ?></option>
<?php endforeach; ?>
</select>

<input type="text" name="subject_name" class="form-control mb-3" placeholder="Subject Name" required>
<input type="text" name="subject_code" class="form-control mb-3" placeholder="Subject Code">
<input type="text" name="semester" class="form-control mb-3" placeholder="Semester">

<button class="btn btn-success">Save Subject</button>
<a href="<?= base_url('admin-subjects') ?>" class="btn btn-secondary">Back</a>

</form>
</div>

</body>
</html>
