<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interview Q&A Portal</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: #2c3e50;
        }
        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }
        .card {
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .card h5 {
            color: #2c3e50;
        }
        .btn-custom {
            background: #3498db;
            color: white;
            font-weight: bold;
            border: none;
        }
        .btn-custom:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">💼 College Interview Q&A Portal</a>
  </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <!-- Add New Question -->
        <div class="col-md-4">
            <div class="card p-3">
                <h4>Add New Question</h4>
                <form action="save.php" method="POST">
                    <input type="text" name="company_name" class="form-control mb-2" placeholder="Company Name" required>
                    <textarea name="question" class="form-control mb-2" placeholder="Enter Question" required></textarea>
                    <textarea name="answer" class="form-control mb-2" placeholder="Enter Answer" required></textarea>
                    <button type="submit" class="btn btn-custom w-100">Save Question</button>
                </form>
            </div>
        </div>

        <!-- Search & Questions List -->
        <!-- Search By Company-->
<div class="card p-3 mb-3">
    <h4>Search by Company</h4>
    <form method="GET" class="row g-2">
        <div class="col-md-10">
            <select name="company" class="form-control" required>
                <option value="">-- Select Company --</option>
                <?php
                $companies = $conn->query("SELECT DISTINCT company_name FROM questions ORDER BY company_name ASC");
                while ($row = $companies->fetch_assoc()) {
                    $selected = ($_GET['company'] ?? '') == $row['company_name'] ? 'selected' : '';
                    echo "<option value='{$row['company_name']}' $selected>{$row['company_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-custom w-100">Show</button>
        </div>
    </form>
</div>

            <!-- Previous Questions -->
            <div class="card p-3">
            <h4>Previous Questions</h4>
            <?php
                $company = $_GET['company'] ?? '';

                $sql = "SELECT * FROM questions WHERE 1=1";
                if (!empty($company)) {
                $companyEscaped = $conn->real_escape_string($company);
                $sql .= " AND company_name='$companyEscaped'";
                }
                $sql .= " ORDER BY created_at DESC";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='card p-3 mb-2'>
                        <h5>📌 {$row['company_name']}</h5>
                        <p><strong>Q:</strong> {$row['question']}</p>
                        <p><strong>A:</strong> {$row['answer']}</p>
                        <small class='text-muted'>Added on: {$row['created_at']}</small>
                        </div>";
                    }
                } else {
                    echo "<p class='text-muted'>No questions found.</p>";
                }
                ?>
                </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>