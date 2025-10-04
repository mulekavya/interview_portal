<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Question</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <?php
  $id = $_GET['id'];
  $q = $conn->query("SELECT * FROM questions WHERE question_id=$id")->fetch_assoc();
  echo "<h3>".$q['question_text']."</h3>";

  $a = $conn->query("SELECT * FROM answers WHERE question_id=$id");
  echo "<h5 class='mt-4'>Answers:</h5>";
  while($row = $a->fetch_assoc()) {
    echo "<div class='alert alert-success'>".$row['answer_text']."</div>";
  }
  ?>
</div>

</body>
</html>