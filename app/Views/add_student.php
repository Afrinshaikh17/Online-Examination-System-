<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Add Student</h1>
    <form action="<?= base_url('save_student') ?>" method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="student_name"><br><br>
        <label for="mobile">Mobile:</label>
        <input type="number" id="mobile" name="student_mobile"><br><br>
        <label for="email">Email:</label>
        <input type="text" id="email" name="student_email"><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>