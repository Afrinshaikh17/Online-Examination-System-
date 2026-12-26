<!DOCTYPE html>
<html>
<head>
<title>Subjects</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>📚 Subjects</h3>

<a href="<?= base_url('admin-subject-add') ?>" class="btn btn-primary mb-3">
➕ Add Subject
</a>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>ID</th>
<th>Course</th>
<th>Subject</th>
<th>Code</th>
<th>Semester</th>
<th>Action</th>
</tr>

<?php foreach($subjects as $s): ?>
<tr>
<td><?= $s['id'] ?></td>
<td><?= $s['course_name'] ?></td>
<td><?= $s['subject_name'] ?></td>
<td><?= $s['subject_code'] ?></td>
<td><?= $s['semester'] ?></td>
<td>
<a href="<?= base_url('admin-subject-edit/'.$s['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="<?= base_url('admin-subject-delete/'.$s['id']) ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete Subject?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

</body>
</html>
