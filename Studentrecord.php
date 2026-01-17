<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
</head>
<body>
<h2>Student Record System</h2>
<a href="addstudent.php">➕ Add Student</a>
<br><br>
    
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Student No</th>
    <th>Name</th>
    <th>Course</th>
    <th>Year Level</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['student_no'] ?></td>
    <td><?= $row['fullname'] ?></td>
    <td><?= $row['course'] ?></td>
    <td><?= $row['year_level'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')">🗑️ Delete</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
