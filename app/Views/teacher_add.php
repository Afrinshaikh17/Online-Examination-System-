<!DOCTYPE html>
<html>
<head>
<title>Add Teacher</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>➕ Add Teacher</h3>

<form method="post" action="<?= base_url('admin-teacher-save') ?>">
<input type="text" name="name" class="form-control mb-3" placeholder="Teacher Name" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-success">Save Teacher</button>
<a href="<?= base_url('admin-teachers') ?>" class="btn btn-secondary">Back</a>
</form>

</div>
</body>
</html>
