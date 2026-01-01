<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #1f1c2c, #3b3a5a);
    }

    .container {
      position: relative;
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(12px);
      padding: 40px 35px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
      width: 340px;
      max-width: 90%;
      animation: fadeIn 1s ease forwards;
    }

    /* Square Close Button */
    .close-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      width: 28px;
      height: 28px;
      border: none;
      border-radius: 6px;
      background: rgba(255,255,255,0.1);
      color: #fff;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .close-btn:hover {
      background: #ff5b5b;
      transform: scale(1.05);
    }

    .container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 26px;
      font-weight: 600;
      color: #fff;
      letter-spacing: 1px;
      animation: slideDown 0.8s ease forwards;
    }

    .form-group {
      position: relative;
      margin-bottom: 22px;
    }

    input {
      width: 100%;
      padding: 14px 14px 14px 10px;
      background: rgba(255,255,255,0.08);
      border: none;
      border-radius: 12px;
      color: #fff;
      font-size: 15px;
      transition: all 0.25s ease;
    }

    input:focus {
      outline: none;
      background: rgba(255,255,255,0.18);
      box-shadow: 0 0 8px rgba(0,183,255,0.5);
    }

    label {
      position: absolute;
      left: 12px;
      top: 14px;
      color: #ccc;
      font-size: 13px;
      pointer-events: none;
      transition: 0.25s ease all;
    }

    input:focus + label,
    input:not(:placeholder-shown) + label {
      top: -10px;
      left: 10px;
      font-size: 12px;
      color: #00b7ff;
      background: rgba(16,21,41,0.8);
      padding: 0 4px;
      border-radius: 5px;
    }

    .login-text {
      text-align: center;
      margin-bottom: 15px;
      color: #bbb;
      font-size: 14px;
    }

    .login-text a {
      color: #00b7ff;
      text-decoration: none;
      transition: 0.3s;
    }

    .login-text a:hover {
      color: #ff008c;
    }

    button {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(45deg, #00b7ff, #e6007e);
      color: #fff;
      font-size: 15px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.35);
    }

    @keyframes fadeIn {
      0% {opacity: 0; transform: translateY(15px);}
      100% {opacity: 1; transform: translateY(0);}
    }

    @keyframes slideDown {
      0% {opacity: 0; transform: translateY(-15px);}
      100% {opacity: 1; transform: translateY(0);}
    }

    @media(max-width: 400px){
      .container {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <button class="close-btn" onclick="window.location.href='index.php'">&times;</button>
    <h2>Sign Up</h2>
    <form action="signup_process.php" method="POST">
      <div class="form-group">
        <input type="text" name="username" placeholder=" " required>
        <label>Username</label>
      </div>
      <div class="form-group">
        <input type="email" name="email" placeholder=" " required>
        <label>Email</label>
      </div>
      <div class="form-group">
        <input type="password" name="password" placeholder=" " required>
        <label>Password</label>
      </div>

      <div class="login-text">
        If you already have an account,
        <a href="login.php">Login</a>
      </div>

      <button type="submit">Sign Up</button>
    </form>
  </div>
</body>
</html>