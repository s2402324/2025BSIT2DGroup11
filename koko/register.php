<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kokobap Login</title>
<?php include 'visuals/returnlogin.php'; ?>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Permanent+Marker&display=swap');
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100px;
      margin: 0;
      background: solid;
      background-image: url("WEB_KOKOBAP/pics/SUSHIBG.jpg");
      font-family: 'Montserrat', sans-serif;
      color: var(--black);
      text-align: center;
      margin: 100px;
    }
    .login-container {
      background: #fff; 
      padding: 40px 30px;
      border: 2px solid #d44521; 
      border-radius: 10px;       
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      gap: 20px;
    }
    
    
    
    .login-container img.logo {
      width: 180px;
      height: auto;
      margin-bottom: 20px;
    }
    .login-btn {
      width: 220px;
      padding: 14px 0;
      background: #d44521; 
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.2s;
    }
    .login-btn:hover {
      background: #a83218;
    }
    .register-link {
      margin-top: 10px;
      font-size: 13px;
    }
    .register-link a {
      color: #d44521;
      text-decoration: none;
    }
    .register-link a:hover {
      text-decoration: underline;
    }
    
        body {
    background-color: #f1e6da;
    display: 
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
    .register-container {
      background-color: white;
      padding: 30px;
      border: 2px solid black;
      border-radius: 12px;
      width: 420px;
      text-align: center;
      justify-content: center;
    }

    h1 {
      font-size: 32px;
      margin-bottom: 20px;
      font-weight: 900;
      text-transform: uppercase;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      text-align: left;
    }

    label {
      font-size: 12px;
      font-weight: bold;
      margin-bottom: 5px;
      text-transform: uppercase;
    }

    input {
      background-color: #ffffffff;
      border: 1px solid black;;
      padding: 12px;
      border-radius: 25px;
      font-size: 14px;
      width: 400px;
      outline: none;
    }

    
    input::placeholder {
      color: gray;
      font-size: 13px;
    }

    .password-note {
      font-size: 11px;
      color: red;
    }

    .color-selection {
      margin: 10px 0;
    }

    
    .color-boxes {
      display: flex;
      gap: 8px;
    }

    .color-box {
      width: 20px;
      height: 20px;
      cursor: pointer;
      border: 1px solid black;
    }

    .btn-submit {
      margin-top: 15px;
      background-color: #d44521;
      color: white ;
      border: none;
      padding: 12px;
      border-radius: 25px;
      font-weight: bold;
  
    }

    .btn-submit:hover {
      background-color: #f17b5dff;
      color: #d44521;
    }

    h1{
         font-family: 'Permanent Marker', 'Montserrat', sans-serif;
        color: #da5437;
    }
  </style>
</head>
<body>

  
 <div class="register-container">
    <h1>Create Account</h1>
    <form action="register_process.php" method="POST">
      <div>
        <label for="fname">First Name</label>
        <input type="text" id="fname" name="fname" placeholder="John" required>
      </div>
      <div>
        <label for="lname">Last Name</label>
        <input type="text" id="lname" name="lname" placeholder="Doe" required>
      </div>
      <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="john@email.com" required>
      </div>
      <div>
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" placeholder="8765 4321" required>
      </div>
      <div>
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" required>
      </div>
      <div>
        <label for="referral">Referral Code (Optional)</label>
        <input type="text" id="referral" name="referral" placeholder="Enter referral code">
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Have at least 8 characters" required>
      </div>

      
      <button type="submit" class="btn-submit">Create</button>
    </form>
  </div>


</body>
</html>
