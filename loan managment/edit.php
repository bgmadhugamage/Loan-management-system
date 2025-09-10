<?php
session_start();
include 'components/connect.php';

if (!isset($_SESSION['manager_id']))
     header('Location: login.php');

$id = (int)
($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM `loan_applications` WHERE id = ?");
$stmt->execute([$id]);
//  single row
$r = $stmt->fetch();
//check if found
if (!$r)
    
     //not found
    die("Not found.");

// push messages
$success_msg[] = "edit successful";
?>

<!Doctype html>
<html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<head>
<title>Form Edit</title>
</head>
<link rel="stylesheet" href="css/form.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<body>
<div class="container-edit">   
        <h2>Edit Application</h2>
        <div class="edit-form-box">  
        <form action="update.php" method="post" enctype="multipart/form-data">
            <div class="box-input">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
 <label> Name</label><input name="name" value="<?= htmlspecialchars($r['name']) ?>">
 <label>Email</label><input name="email" value="<?= htmlspecialchars($r['email']) ?>">
<label>Tel</label><input name="tel" value="<?= htmlspecialchars($r['tel']) ?>">
  <label>Occupation</label><input name="occupation" value="<?= htmlspecialchars($r['occupation']) ?>">
  <label>Salary</label><input name="salary" value="<?= htmlspecialchars($r['salary']) ?>">
  <label>Replace Paysheet (PDF)</label>
  <input type="file" name="paysheet" accept="application/pdf">
  <button>Update</button>

    <hr>
                <a href="dashboard.php" class="back-link"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
            </form> 
        </div>
    </div>  
        <!--  Alert messages display -->
<?php include 'components/alert.php'; ?>
</body>
</html>
