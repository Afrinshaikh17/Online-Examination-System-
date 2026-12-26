<!DOCTYPE html>
<html>
<head>
<title>Edit Subject</title>
<link href="https://cdn.jsdelivr.net/npmbootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>✏ Edit Subject</h3>

<form method="post" action="<?= base_url('admin-subject-update/'.$subject['id']) ?>">
<input type="text" name="subject_name" class="form-control mb-3"
value="<?= $subject['subject_name'] ?>" required>

<input type="text" name="course_name" class="form-control mb-3"
value="<?= $subject['course_name'] ?? '' ?>">

<button class="btn btn-success">Update</button>
<a href="<?= base_url('admin-subjects') ?>" class="btn btn-secondary">Back</a>
</form>

</div>
</body>
</html>
