<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === 'admin' && $password === 'admin') {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_name'] = 'Administrator';
    header("Location: index_admin.php"); 
    exit();
} else {
    echo "<script>
            alert('Invalid username or password. Please try again.');
            window.history.back();
          </script>";
    exit();
}
?>
