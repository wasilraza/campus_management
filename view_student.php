<?php
include 'config.php';
$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>View Students</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="header">Student List</div>
  <div class="container">
    <div class="menu">
      <a href="index.php">🏠 Home</a>
      <a href="add_student.php" class="secondary">➕ Add Student</a>
    </div>

    <table>
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Action</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id']; ?></td>
          <td><?= $row['name']; ?></td>
          <td><?= $row['email']; ?></td>
          <td><?= $row['phone']; ?></td>
          <td><?= $row['course']; ?></td>
          <td>
            <a href="edit_student.php?id=<?= $row['id']; ?>">✏️ Edit</a> |
            <a href="delete_student.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this student?');">🗑️ Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
