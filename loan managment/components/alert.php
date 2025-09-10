<?php echo 
"<script>console.log('alert.php loaded');</script>"; 

if(isset($success_msg)){
    foreach($success_msg as $msg) {
        echo "<script>swal('".$msg."', '', 'success');</script>";
    }
}
if(isset($warning_msg)){
    foreach($warning_msg as $msg) {
        echo "<script>swal('".$msg."', '', 'warning');</script>";
    }
}
?>
