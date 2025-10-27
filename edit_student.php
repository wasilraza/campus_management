<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $course = $_POST['course'];

  $conn->query("UPDATE students SET name='$name', email='$email', phone='$phone', course='$course' WHERE id=$id");
  header("Location: view_student.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="header">Edit Student</div>
  <div class="container">
    <form method="post">
      <label>Name:</label><br>
      <input type="text" name="name" value="<?= $row['name']; ?>"><br><br>

      <label>Email:</label><br>
      <input type="email" name="email" value="<?= $row['email']; ?>"><br><br>

      <label>Phone:</label><br>
      <input type="text" name="phone" value="<?= $row['phone']; ?>"><br><br>

      <label>Course:</label><br>
      <input type="text" name="course" value="<?= $row['course']; ?>"><br><br>

      <button type="submit">Update</button>
    </form>
  </div>
</body>
</html>
