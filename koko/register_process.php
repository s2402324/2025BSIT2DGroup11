<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $fname     = $_POST['fname'];
    $lname     = $_POST['lname'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $dob       = $_POST['dob'];
    $referral  = $_POST['referral'];
    $password  = $_POST['password'];

   
    echo "<script>
            alert('Thank you for registering!');
            window.location.href = 'index_user.php'; // redirect to login or any page
          </script>";
}
?>
