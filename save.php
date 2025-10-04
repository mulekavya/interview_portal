<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $conn->real_escape_string($_POST['company_name']);
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);

    $sql = "INSERT INTO questions (company_name, question, answer) 
            VALUES ('$company', '$question', '$answer')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // Redirect back
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>