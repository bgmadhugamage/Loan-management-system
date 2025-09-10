
<?php
session_start();
include 'components/connect.php'; // DB connection

$warning_msg = []; // initialize

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$name || !$password) {
        $warning_msg[] = "Username and Password are required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM `manager` WHERE name = ? AND password = ?");
        $stmt->execute([$name, $password]); 
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            session_regenerate_id(true);
            $_SESSION['manager_id'] = $row['id'];
            $_SESSION['manager_name'] = $row['name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $warning_msg[] = "Username or Password wrong.";
        }
    }
}
?>



<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bank Manager Login</title>
  <link rel="stylesheet" href="css/form.css">
  <!--add font awesome-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

</head>
<body>
<div class="form-container">
  <h2>Bank Manager Login</h2>
  <form method="POST" enctype="multipart/form-data">
  
    <div class="login-form-box">
    <div class="box-input">
      <input name="name" class="form-control" placeholder="Username" required>
      <input name="password" type="password" class="form-control" placeholder="Password" required>
    </div>
    </div>
    <button>Login</button>
  </form>
<a href="index.php"> <i class="fa-solid fa-arrow-left"></i>Back to Home</a>
  
</div>
<!--  Alert messages display -->
<?php include 'components/alert.php'; ?>
</body>
</html>
 