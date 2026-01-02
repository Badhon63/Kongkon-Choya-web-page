<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thank You | Kongkon Choya</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #fff7f3;
      color: #4a2c2a;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    .thankyou-box {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      padding: 60px 40px;
      max-width: 450px;
      animation: fadeIn 1.2s ease;
    }

    .thankyou-box img {
      width: 80px;
      margin-bottom: 20px;
    }

    h1 {
      color: #b56d46;
      font-size: 28px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    p {
      font-size: 17px;
      color: #6b4c47;
      margin-bottom: 25px;
    }

    a {
      text-decoration: none;
      background: #b56d46;
      color: #fff;
      padding: 10px 28px;
      border-radius: 25px;
      transition: 0.3s ease;
      font-weight: 500;
    }

    a:hover {
      background: #8f5230;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    footer {
      position: absolute;
      bottom: 20px;
      font-size: 13px;
      color: #a57b70;
    }
  </style>
</head>
<body>
  <div class="thankyou-box">
    <img src="" alt="Thank You">
    <h1>Thank You So Much!</h1>
    <p>Your order has been confirmed.<br>We truly appreciate your trust in <strong>Kongkon Choya</strong>.</p>
    <a href="index.php">← Back to Home</a>
  </div>

  <footer>
    © <?php echo date("Y"); ?> Kongkon Choya — Handcrafted Bangles & Antique Jewels
  </footer>
</body>
</html>
