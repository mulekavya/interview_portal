<?php session_start(); if($_SESSION['role'] != 'admin'){ header("Location: index.php"); exit; } ?>
<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Question</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2>Add New Question</h2>
  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Company ID</label>
      <input type="number" name="company_id" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Question</label>
      <textarea name="question_text" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Answer</label>
      <textarea name="answer_text" class="form-control" rows="3" required></textarea>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Difficulty</label>
        <input type="text" name="difficulty" class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Year</label>
        <input type="number" name="year" class="form-control">
      </div>
    </div>
    <button type="submit" class="btn btn-primary w-100">Submit</button>
  </form>
</div>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $cid = $_POST['company_id'];
    $q   = $_POST['question_text'];
    $a   = $_POST['answer_text'];
    $d   = $_POST['difficulty'];
    $y   = $_POST['year'];

    $conn->query("INSERT INTO questions(company_id,question_text,difficulty,year) 
                  VALUES('$cid','$q','$d','$y')");
    $qid = $conn->insert_id;
    $conn->query("INSERT INTO answers(question_id,answer_text) VALUES('$qid','$a')");
    echo "<script>alert('✅ Question added successfully!');window.location='index.php';</script>";
}
?>
</body>
</html>