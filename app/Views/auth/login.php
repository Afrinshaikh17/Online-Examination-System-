<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($role) ?> Login | Online Exam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #667eea, #764ba2);
            height: 100vh;
        }

        .card {
            border-radius: 18px;
        }

        /* ROLE BADGE */
        .role-box {
            text-align: center;
            margin-bottom: 20px;
        }

        .role-badge {
            display: inline-block;
            padding: 10px 30px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 18px;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .role-admin {
            background: linear-gradient(135deg, #ff9800, #ff5722);
        }

        .role-teacher {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
        }

        .role-student {
            background: linear-gradient(135deg, #2196f3, #0d47a1);
        }
    </style>
</head>

<body>
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card p-4 shadow" style="width: 400px;">

        <!-- 🔥 ROLE SHOW (CENTER + FORM KE UPAR) -->
        <div class="role-box">
            <div class="role-badge role-<?= $role ?>">
                <?= ucfirst($role) ?> Login
            </div>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form method="post" action="/login-post">
            <input type="hidden" name="role" value="<?= $role ?>">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="Enter email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-dark">
                    Login
                </button>
            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
