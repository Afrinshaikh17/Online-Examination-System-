<h1>Student List</h1>

<table style="width:100%" border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>

    <?php foreach($students as $student){ ?>
        <tr>
            <td><?=$student['student_id']?></td>
            <td><?=$student['student_name']?></td>
            <td><?=$student['student_mobile']?></td>
            <td><?=$student['student_email']?></td>
        </tr>
    <?php } ?>

</table>