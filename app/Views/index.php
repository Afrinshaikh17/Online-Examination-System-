<!DOCTYPE html>
<html lang="en">
<head>
    <title>Online Examination System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7ff;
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

<!-- 🎯 HERO -->
<section class="hero text-center">
    <div class="container">
        <div class="hero-icon mb-3">
            <i class="fa-solid fa-laptop-code"></i>
        </div>
        <h1 class="fw-bold display-5">Online Examination System</h1>
        <p class="lead">Secure • Fast • Role-Based Platform</p>
        <a href="/login/student" class="btn btn-warning btn-lg px-5 mt-3">
            Start Exam
        </a>
    </div>
</section>

<!-- 🧩 FEATURES -->
<div class="container my-5 pt-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card feature-card text-center p-4 h-100">
                <div class="icon-circle admin">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h4>Admin Panel</h4>
                <p>Manage teachers, students & view exam analytics</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card text-center p-4 h-100">
                <div class="icon-circle teacher">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <h4>Teacher Panel</h4>
                <p>Create exams, add MCQs & monitor student results</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card text-center p-4 h-100">
                <div class="icon-circle student">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <h4>Student Panel</h4>
                <p>Attempt exams and get instant result reports</p>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-white text-center py-3">
    © <?= date('Y') ?> Online Examination System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
