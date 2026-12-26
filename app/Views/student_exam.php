<form method="post" action="<?= base_url('student-submit-exam') ?>">
<input type="hidden" name="exam_id" value="<?= $exam_id ?>">

<?php $i=1; foreach($questions as $q): ?>
<p><b><?= $i++ ?>. <?= $q['question'] ?></b></p>

<input type="radio" name="ans[<?= $q['id'] ?>]" value="A"> <?= $q['option_a'] ?><br>
<input type="radio" name="ans[<?= $q['id'] ?>]" value="B"> <?= $q['option_b'] ?><br>
<input type="radio" name="ans[<?= $q['id'] ?>]" value="C"> <?= $q['option_c'] ?><br>
<input type="radio" name="ans[<?= $q['id'] ?>]" value="D"> <?= $q['option_d'] ?><br>
<hr>
<?php endforeach; ?>

<button class="btn btn-primary">Submit Exam</button>
</form>
