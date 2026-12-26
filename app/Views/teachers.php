<!DOCTYPE html>
<html>
<head>
<title>Manage Teachers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>👩‍🏫 Manage Teachers</h3>

<a href="<?= base_url('admin-teacher-add') ?>" class="btn btn-primary mb-3">
➕ Add Teacher
</a>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php foreach($teachers as $t): ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['name'] ?></td>
<td><?= $t['email'] ?></td>
<td>
<a href="<?= base_url('admin-teacher-delete/'.$t['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Teacher?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>
