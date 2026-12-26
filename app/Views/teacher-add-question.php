<!DOCTYPE html>
<html>
<head>
    <title>Add Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Teacher Panel</span>
    <a href="<?= base_url('teacher-exams') ?>" class="btn btn-light btn-sm">Manage Exams</a>
  </div>
</nav>

<div class="container mt-4">
    <h3>➕ Add Question</h3>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('teacher-save-question') ?>">
        <input type="hidden" name="exam_id" value="<?= $exam_id ?>">

        <div class="mb-2">
            <textarea name="question" class="form-control" placeholder="Enter Question" required></textarea>
        </div>

        <div class="mb-2">
            <input type="text" name="option_a" class="form-control" placeholder="Option A" required>
        </div>
        <div class="mb-2">
            <input type="text" name="option_b" class="form-control" placeholder="Option B" required>
        </div>
        <div class="mb-2">
            <input type="text" name="option_c" class="form-control" placeholder="Option C" required>
        </div>
        <div class="mb-2">
            <input type="text" name="option_d" class="form-control" placeholder="Option D" required>
        </div>

        <div class="mb-2">
            <label>Correct Option:</label>
            <select name="correct_option" class="form-control" required>
                <option value="">Select Correct Option</option>
                <option value="option_a">A</option>
                <option value="option_b">B</option>
                <option value="option_c">C</option>
                <option value="option_d">D</option>
            </select>
        </div>

        <div class="mt-3">
            <button type="submit" name="action" value="add_another" class="btn btn-primary">
                Add Another Question
            </button>
            <button type="submit" name="action" value="save_finish" class="btn btn-success">
                Save & Finish
            </button>
        </div>
    </form>
</div>

</body>
</html>
