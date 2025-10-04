<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Questions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <?php
  $id = $_GET['id'];
  $company = $conn->query("SELECT * FROM companies WHERE company_id=$id")->fetch_assoc();
  echo "<h2 class='mb-4'>".$company['name']." - Questions</h2>";

  $q = $conn->query("SELECT * FROM questions WHERE company_id=$id");
  if($q->num_rows == 0){
      echo "<div class='alert alert-warning'>No questions yet for this company.</div>";
  }
  while($row = $q->fetch_assoc()) {
    echo "
    <div class='card mb-3 shadow-sm'>
      <div class='card-body'>
        <h5>".$row['question_text']."</h5>
        <a href='question.php?id=".$row['question_id']."' class='btn btn-outline-primary btn-sm mt-2'>View Answer</a>
      </div>
    </div>";
  }
  ?>
</div>
</body>
</html>