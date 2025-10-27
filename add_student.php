<?php
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $course = $_POST['course'];

  $sql = "INSERT INTO students (name, email, phone, course) VALUES ('$name', '$email', '$phone', '$course')";
  if ($conn->query($sql)) {
    $message = "✅ Student added successfully!";
  } else {
    $message = "❌ Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Student</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="header">Add Student</div>
  <div class="container">
    <div class="menu">
      <a href="index.php">🏠 Home</a>
      <a href="view_student.php" class="secondary">📋 View Students</a>
    </div>

    <?php if ($message): ?>
      <div class="success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
      <label>Name:</label><br>
      <input type="text" name="name" required><br><br>

      <label>Email:</label><br>
      <input type="email" name="email" required><br><br>

      <label>Phone:</label><br>
      <input type="text" name="phone"><br><br>

      <label>Course:</label><br>
      <input type="text" name="course"><br><br>

      <button type="submit">Add Student</button>
    </form>
  </div>
</body>
</html>
