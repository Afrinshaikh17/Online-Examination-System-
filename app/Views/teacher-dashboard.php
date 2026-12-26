<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Teacher Dashboard</span>
    <div>
      <span class="text-white me-3">
        <?= session('name') ?>
      </span>
      <a href="<?= base_url('logout') ?>" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <h3>Welcome <?= session('name') ?> 👋</h3>
  <p>You are logged in as <b>Teacher</b></p>

  <div class="row g-3">

    <!-- <div class="col-md-4">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <a href="<?= base_url('teacher-subjects') ?>" class="btn btn-outline-primary mt-2">
View My Subjects
</a>
          <p>View your assigned subjects</p>
        </div>
      </div>
    </div> -->

    <div class="col-md-4">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <a href="<?= base_url('teacher-exams') ?>" class="btn btn-primary">
➕ Create Exam
</a>
<p>Create MCQ exams</p>

        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5>View Students</h5>
          <p>Check student performance</p>
        </div>
      </div>
    </div>

  </div>

</div>

</body>
</html>
