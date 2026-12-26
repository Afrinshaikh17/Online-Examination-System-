<!DOCTYPE html>
<html>
<head>
    <title>Start Exam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .exam-card {
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .question-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-left: 5px solid #0d6efd;
        }

        .question-box p {
            font-size: 16px;
            font-weight: 600;
        }

        .option label {
            display: block;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .option input {
            margin-right: 8px;
        }

        .option label:hover {
            background: #f1f5ff;
        }

        .submit-btn {
            font-size: 18px;
            padding: 10px 30px;
            border-radius: 30px;
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">
    <div class="card exam-card p-4">

        <h3 class="mb-4 text-center text-primary">
            📝 Attempt Exam
        </h3>

        <form method="post" action="<?= base_url('student/submit-exam/'.$exam['id']) ?>">

            <?php $i=1; foreach($questions as $q): ?>
                <div class="question-box">
                    <p>Q<?= $i++ ?>. <?= $q['question'] ?></p>

                    <div class="option">
                        <label>
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="A">
                            <?= $q['option_a'] ?>
                        </label>

                        <label>
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="B">
                            <?= $q['option_b'] ?>
                        </label>

                        <label>
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="C">
                            <?= $q['option_c'] ?>
                        </label>

                        <label>
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="D">
                            <?= $q['option_d'] ?>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success submit-btn">
                    ✅ Submit Exam
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
