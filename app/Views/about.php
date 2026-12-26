<!DOCTYPE html>
<html lang="en">
<head>
    <title>About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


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
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #fdfbfb, #ebedee);
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 80px 20px;
            border-radius: 0 0 50px 50px;
        }

        .hero img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        /* SECTION */
        .section {
            padding: 60px 0;
        }

        .card-box {
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-8px);
        }

        .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        /* COLORS */
        .bg-blue { background: linear-gradient(45deg,#396afc,#2948ff); color:white; }
        .bg-green { background: linear-gradient(45deg,#11998e,#38ef7d); color:white; }
        .bg-orange { background: linear-gradient(45deg,#f7971e,#ffd200); color:white; }

        /* FOOTER */
        footer {
            background: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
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

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h1 class="mb-3">🎓 About Our Examination System</h1>
                <p class="lead">
                    We provide a modern, secure and easy-to-use online examination platform
                    for students, teachers and administrators.
                </p>
                <p>
                    Our system helps manage exams, questions, results and reports efficiently
                    with a clean and user-friendly interface.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="https://cdn.pixabay.com/photo/2015/07/17/22/43/student-849825_1280.jpg" alt="About Image">
            </div>

        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section">
    <div class="container">

        <h2 class="text-center mb-5">✨ Why Choose Us?</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-box bg-blue text-center">
                    <div class="icon">📝</div>
                    <h4>Online Exams</h4>
                    <p>
                        Conduct exams online with automatic evaluation and instant results.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box bg-green text-center">
                    <div class="icon">👩‍🏫</div>
                    <h4>Teacher Friendly</h4>
                    <p>
                        Teachers can easily create exams, add questions and view student results.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box bg-orange text-center">
                    <div class="icon">📊</div>
                    <h4>Detailed Reports</h4>
                    <p>
                        Admin gets full reports of students, exams and performance.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- MISSION -->
<section class="section bg-light">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <img src="https://cdn.pixabay.com/photo/2016/11/29/09/32/analysis-1869238_1280.jpg"
                     class="img-fluid rounded shadow">
            </div>

            <div class="col-md-6">
                <h2>🎯 Our Mission</h2>
                <p class="mt-3">
                    Our mission is to simplify the examination process using technology
                    and provide a reliable platform for education institutions.
                </p>
                <ul>
                    <li>✔ Easy exam management</li>
                    <li>✔ Secure student data</li>
                    <li>✔ Fast & accurate results</li>
                    <li>✔ Modern UI & UX</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    © <?= date('Y') ?> Online Examination System | All Rights Reserved
</footer>

</body>
</html>
