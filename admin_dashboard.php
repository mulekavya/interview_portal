<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Delete question
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM questions WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch questions
$result = $conn->query("SELECT * FROM questions ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Admin Dashboard</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>
</nav>

<div class="container mt-4">
    <h3>Manage Questions</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Company</th>
            <th>Question</th>
            <th>Answer</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['company_name']); ?></td>
            <td><?= htmlspecialchars($row['question']); ?></td>
            <td><?= htmlspecialchars($row['answer']); ?></td>
            <td>
                <a href="edit_question.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="admin_dashboard.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this question?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h4 class="mt-4">Add New Question</h4>
    <form action="save.php" method="POST" class="row g-2">
        <div class="col-md-3">
            <input type="text" name="company_name" class="form-control" placeholder="Company" required>
        </div>
        <div class="col-md-3">
            <textarea name="question" class="form-control" placeholder="Question" required></textarea>
        </div>
        <div class="col-md-3">
            <textarea name="answer" class="form-control" placeholder="Answer" required></textarea>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-success w-100">Save</button>
        </div>
    </form>
</div>
</body>
</html>