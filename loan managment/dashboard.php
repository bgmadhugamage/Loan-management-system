<?php

session_start(); 
require 'components/connect.php';

// session check
if (!isset($_SESSION['manager_id'])) { 
    header('Location: login.php'); 
    exit;
}

$stmt = $conn->query("SELECT * FROM `loan_applications` ORDER BY created_at DESC");
$rows = $stmt->fetchAll();
?>


<!doctype html>
<html>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!--link css/form.css-->
<link rel="stylesheet" href="css/form.css">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!--add font awesome-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SweetAlert  -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
<div class="container">
  <div class="d-flex justify-content-between mb-3">
    <h3>Loan Applications</h3>
    <div>
      Logged in as <strong><?=htmlspecialchars($_SESSION['manager_name'])?></strong>
      <a class="btn btn-sm btn-secondary ms-2" href="logout.php">Logout</a>
    </div>
  </div>

<div class="table-responsive">
   <table class="table table-striped table-bordered">
  
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Email</th><th>Tel</th><th>Occupation</th><th>Salary</th><th>Paysheet</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= htmlspecialchars($r['tel']) ?></td>
        <td><?= htmlspecialchars($r['occupation']) ?></td>
        <td><?= htmlspecialchars($r['salary']) ?></td>
        <td>
            
           <?php if (!empty($r['paysheet'])): ?>
              <a href="download.php?file=<?= urlencode($r['paysheet']) ?>">Download</a>

    
<?php endif; ?>

        </td>
        <td>
          <!--add edit and delete buttons-->
          <a class="btn btn-sm btn-primary" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this application?');">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="login.php"> <i class="fa-solid fa-arrow-left"></i>Back</a>
</div>
</div>

</body></html>
