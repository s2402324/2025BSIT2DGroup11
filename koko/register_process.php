<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form inputs
    $fname     = $_POST['fname'];
    $lname     = $_POST['lname'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $dob       = $_POST['dob'];
    $referral  = $_POST['referral'];
    $password  = $_POST['password'];

    // ⚠️ For demo purposes only (no DB yet)
    // Here you can insert into a database if needed
    // Example (commented):
    /*
    $conn = new mysqli("localhost", "root", "", "your_database");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $sql = "INSERT INTO users (fname, lname, email, phone, dob, referral, password)
            VALUES ('$fname', '$lname', '$email', '$phone', '$dob', '$referral', '$password')";
    $conn->query($sql);
    $conn->close();
    */

    // After processing → show success message and redirect
    echo "<script>
            alert('Thank you for registering!');
            window.location.href = 'index_user.php'; // redirect to login or any page
          </script>";
}
?>
