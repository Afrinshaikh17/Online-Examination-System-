<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<title>Student Registration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7ff;
        }
body{
    background: linear-gradient(120deg,#667eea,#764ba2);
}
.card{
    border-radius:18px;
}
        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .nav-link {
            color: #fff !important;
            font-weight: 500;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
            url("https://images.unsplash.com/photo-1581091870620-4db9f0ef25df?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMTc3fDB8MHwxfHNlYXJjaHwxfHxleGFtJTIwY29tcHV0ZXJ8ZW58MHx8fHwxNjUwMDA0NzM0&ixlib=rb-4.0.3&q=80&w=1080");
            background-size: cover;
            background-position: center;
            color: white;
            padding: 140px 0;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }
        .hero-icon {
            font-size: 80px;
            color: #ffc107;
        }
        .hero h1 {
            font-weight: 700;
            font-size: 3rem;
        }
        .hero p {
            font-size: 1.2rem;
        }

        /* Feature cards */
        .feature-card {
            border-radius: 20px;
            transition: 0.4s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.2);
        }
        .icon-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            margin: 0 auto 15px;
            color: white;
        }
        .admin { background: linear-gradient(135deg, #667eea, #5a67d8); }
        .teacher { background: linear-gradient(135deg, #38b2ac, #2f855a); }
        .student { background: linear-gradient(135deg, #ed64a6, #c53030); }

        /* Footer */
        footer {
            background: #1e293b;
        }
    </style>
</head>
<body>

<!-- 🌈 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark shadow fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">
        <i class="fa-solid fa-graduation-cap"></i> Online Exam
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('student/register') ?>">Register</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Login</a>
          <ul class="dropdown-menu">
            <a class="dropdown-item" href="/login?role=teacher">Teacher</a>
            <a class="dropdown-item" href="/login?role=admin">Admin</a>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width:520px;">
<h4 class="text-center mb-3">🎓 Student Registration</h4>

<?php if(session()->getFlashdata('error')): ?>
<div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<form method="post" action="<?= base_url('student/register-post') ?>">

<div class="row">
<div class="col-md-6 mb-3">
<label>Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Confirm Password</label>
<input type="password" name="confirm_password" class="form-control" required>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Date of Birth</label>
<input type="date" name="dob" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option value="">Select</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>
</div>

<div class="mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control">
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<button class="btn btn-primary w-100">Register</button>

<p class="text-center mt-3">
Already Registered? <a href="<?= base_url('student/login') ?>">Login</a>
</p>

</form>
</div>
</div>

</body>
</html>
