<?php
include 'initialize.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

//$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
//$stmt->execute([$id]);
//$student = $stmt->fetch(PDO::FETCH_ASSOC);

$student = mysqli_query($connection, "SELECT * FROM users WHERE id = $id")->fetch_assoc();

if (!$student) {
    echo("Student not found.");
}else{
    $student = new stdClass();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id   = trim($_POST['student_id']);
    $full_name    = trim($_POST['full_name']);
    $course       = trim($_POST['course']);
    $year_level   = trim($_POST['year_level']);
    $contact      = trim($_POST['contact']);
    $email        = trim($_POST['email']);
    $status       = $_POST['status'];

    $stmt = $pdo->prepare("
        UPDATE students 
        SET student_id=?, full_name=?, course=?, year_level=?, contact=?, email=?, status=?
        WHERE id=?
    ");
    $stmt->execute([$student_id, $full_name, $course, $year_level, $contact, $email, $status, $id]);

    header("Location: index.php?success=Student updated");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Edit Student</h2>

    <form method="POST" class="card p-4">
        <div class="mb-3">
            <label class="form-label">Student ID</label>
            <input type="text" name="student_id" class="form-control" value="<?= htmlspecialchars($student['student_id']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($student['full_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Course/Program</label>
            <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($student['course']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Year Level</label>
            <input type="text" name="year_level" class="form-control" value="<?= htmlspecialchars($student['year_level']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact</label>
            <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($student['contact']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option <?= $student['status']=='Active'?'selected':'' ?>>Active</option>
                <option <?= $student['status']=='Dropped'?'selected':'' ?>>Dropped</option>
                <option <?= $student['status']=='Graduated'?'selected':'' ?>>Graduated</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>