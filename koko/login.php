<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kokobap Login</title>
<?php include 'visuals/returnlogin.php'; ?>
  <style>
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100px;
      margin: 0;
      background: #F8F5EF;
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
    
    .social-links {
  display: flex;
  gap: 15px;
  margin-top: 20px;
}

.social-links a img {
  width: 40px;   
  height: 40px;
  transition: transform 0.2s ease;
}

.social-links a img:hover {
  transform: scale(1.2);
}
    
    .login-container img.logo {
      width: 200px;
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
    .socials {
      display: flex;
      gap: 18px;
      justify-content: center;
      padding: 20px;
    }
    .socials .social {
      width: 40px;
      height: 40px;
      background: #ddd;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    /* placeholder icons */
    .social::after {
      content: ""; /* empty placeholder, replace with <img> */
    }
  </style>
</head>
<body>

  <div class="login-container">
    <img src="WEB_KOKOBAP/pics/LOGO.png" alt="Kokobap Logo" class="logo">

    <button class="login-btn" onclick="window.location.href='admin_login.php'">ADMIN</button>
    <button class="login-btn" onclick="window.location.href='customer_login.php'">CUSTOMER</button>

    <div class="register-link">
      Not registered yet? <a href="register.php">Register</a>
    </div>
  

  <div class="social-links">
  <a href="https://www.facebook.com/KokobapBCD" target="_blank">
    <img src="WEB_KOKOBAP/pics/FB.png" alt="Facebook">
  </a>
  <a href="https://www.twitter.com/YourProfile" target="_blank">
    <img src="WEB_KOKOBAP/pics/3.png" alt="Twitter">
  </a>
  <a href="https://www.instagram.com/YourProfile" target="_blank">
    <img src="WEB_KOKOBAP/pics/2.png" alt="Instagram">
  </a>
  <a href="https://www.youtube.com/YourChannel" target="_blank">
    <img src="WEB_KOKOBAP/pics/4.png" alt="YouTube">
  </a>
</div>
  </div>
</body>
</html>
