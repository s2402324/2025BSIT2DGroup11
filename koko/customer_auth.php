<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === 'User' && $password === '123') {
    $_SESSION['customer_logged_in'] = true;
    $_SESSION['customer_username'] = $username;
    $_SESSION['customer_id'] = 'CUST001'; // Simple customer ID for orders
    header("Location: index_user.php"); 
    exit();
} else {
    echo "<script>
            alert('Invalid username or password. Please try again.');
            window.history.back();
          </script>";
    exit();
}
?>
