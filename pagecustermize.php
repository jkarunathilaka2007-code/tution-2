<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customize Page</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #0f172a; /* Theme background */
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      flex-direction: column;
    }

    h1 {
      font-size: 2.5rem;
      margin-bottom: 40px;
      text-align: center;
      animation: fadeInDown 1s forwards;
    }

    .button-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      animation: fadeInUp 1.2s forwards;
    }

    .btn {
      background: #1e293b; /* Button color theme */
      color: #fff;
      padding: 18px 35px;
      border: none;
      border-radius: 12px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      position: relative;
      overflow: hidden;
    }

    .btn:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 25px rgba(0,0,0,0.5);
      background: linear-gradient(135deg, #4f46e5, #6366f1);
    }

    /* Button animation entry */
    @keyframes fadeInDown {
      0% { opacity: 0; transform: translateY(-30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media(max-width:768px){
      .btn {
        width: 80%;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <h1>Choose Your Device Category</h1>
  <div class="button-container">
    <a href="custermize.php" class="btn">Mobile Phones</a>
    <a href="laptopcustermize.php" class="btn">Laptop</a>
    <a href="smartwatcherscustermize.php" class="btn">Smart Watchers</a>
    <a href="cameracustermize.php" class="btn">Cameras</a>
    <a href="otherscustermize.php" class="btn">Others</a>
  </div>
</body>
</html>