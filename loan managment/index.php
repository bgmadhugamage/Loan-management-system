<?php

//add db connection and alert
include 'components/connect.php';   
include 'components/alert.php';

// Form submission
$success = "";
$warning = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $tel = htmlspecialchars($_POST['tel']);
    $occupation = htmlspecialchars($_POST['occupation']);
    $salary = htmlspecialchars($_POST['monthly_salary']);

    $paysheet = null; 
    if (isset($_FILES['paysheet']) && $_FILES['paysheet']['error'] == 0) {
        $file = $_FILES['paysheet'];

        // Validate PDF
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if ($mime != 'application/pdf') {
            $warning_msg[] = "Paysheet must be a PDF file!";
        } else {
            $uniqueName = bin2hex(random_bytes(8)) . '_' . time() . '.pdf';
            $destination = 'uploads/' . $uniqueName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $paysheet = $uniqueName;
            } else {
                $warning_msg[] = "Failed to upload paysheet.";
            }
        }
    } else {
        $warning_msg[] = "Paysheet is required!";
    }
    //  validation
    if (empty($name) || empty($email) || empty($tel) || empty($occupation) || empty($salary)) {
        $warning_msg[] = "All fields are required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $warning_msg[] = "Invalid email format!";
    } else if (!is_numeric($salary)) {
        $warning_msg[] = "Salary must be a number!";
    } else {
        $stmt = $conn->prepare("INSERT INTO loan_applications (name, email, tel, occupation, salary,paysheet) VALUES (?, ?, ?, ?, ?,?)");
        if ($stmt->execute([$name, $email, $tel, $occupation, $salary,$paysheet])) {
            $success_msg[] = "Loan application submitted successfully!";
        } else {
            $warning_msg[] = "Failed to submit loan application.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Loan Application Form</title>
<link rel="stylesheet" href="css/form.css">

<!-- Font Awesome  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SweetAlert  -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
<div class="container">
    <h2>Loan Application Form</h2>

<div class="form-box">
    <form method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="tel" placeholder="Telephone" required pattern="[0-9]{10}" title="Enter 10 digit phone number">
    <input type="text" name="occupation" placeholder="Occupation" required>
    <span class="input-group-text">Rs.</span>
    <input type="number" name="monthly_salary" placeholder="Monthly Salary" required min="1">
    Paysheet (PDF only)
    <input name="paysheet" type="file" accept="application/pdf" class="form-control" required>
     <button class="btn btn-primary">Submit Application</button>
     <hr>
  <a href="login.php">Bank Manager? <i class="fa-solid fa-arrow-right"></i>Login</a>
</div>
    </form>
    </div>
    </div>
    
  


<!--  Alert messages display -->
<?php include 'components/alert.php'; ?>
<script src="js/form.js"></script>



</body>
</html>
