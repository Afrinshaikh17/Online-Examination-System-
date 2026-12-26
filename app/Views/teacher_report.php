<!DOCTYPE html>
<html>
<head>
<title>Teacher Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@media print {
    .no-print {
        display: none;
    }
}
</style>
</head>

<body>

<div class="container mt-4">
<div class="text-center mb-4">
    <h3>📊 Teacher Report</h3>
    <p>Admin Added Teachers List</p>
</div>

<button class="btn btn-primary no-print mb-3" onclick="window.print()">
🖨️ Print
</button>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>

<?php foreach($users as $t): ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['name'] ?></td>
<td><?= $t['email'] ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>
