<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>About Us — Kongkon Choya (Hand made Bangles and Antique Jewels)</title>
  <style>
    <?php
session_start();
include 'db_connect1.php'; 
define('SITE_EMAIL', 'limaakterbadhon9@gmail.com');
define('SITE_PHONE', '+8801686404446');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $appointment_date = htmlspecialchars($_POST['appointment_date']);
    $message = htmlspecialchars($_POST['message']);

   
    $sql = "INSERT INTO appointments (name, email, appointment_date, message)
            VALUES ('$name', '$email', '$appointment_date', '$message')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "ধন্যবাদ $name! আপনার অ্যাপয়েন্টমেন্ট বুক করা হয়েছে $appointment_date তারিখের জন্য। আমরা শীঘ্রই কনফার্ম করব।";
    } else {
        $_SESSION['success_message'] = "Sorry, something went wrong: " . $conn->error;
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

    
    :root {
 --muted:black;
      --primary: #a38d53ff;
      --primary-dark: brown;
      --card: white;
      --bg: #f9f5f0;
      --text: #5c4b37;
      --border: #a69e93;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI',  Roboto, Arial, sans-serif;
    }
    
    body {
      background-color: var(--bg);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
  
    .header {
      background-color:  rgba(202, 180, 180, 0.75);
      border-bottom: 2px solid var(--border);
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .header .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }
    
    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .brand img {
      width: 50px;
      height: 50px;
      object-fit: contain;
      
    }
    
    .nav {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    
    .nav a {
      text-decoration: none;
      color: var(--text);
      font-weight: 600;
      padding: 8px 16px;
      border-radius: 25px;
      transition: all 0.3s ease;
    }
    
    .nav a:hover {
      color: var(--primary);
      background-color: rgba(184, 134, 11, 0.1);
    }
    
    
    main {
      flex: 1;
      padding: 40px 0;
    }
    
    .about {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
   
    section {
      background: var(--card);
      padding: 25px;
      border-radius: 15px;
      margin-bottom: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      border: 1px solid var(--border);
    }
    
    h2 {
      color: var(--primary);
      margin-bottom: 15px;
      font-size: 1.8rem;
    }
    
    h3 {
      color: var(--text);
      margin-bottom: 8px;
      font-size: 1.3rem;
    }
    
    h4 {
      color: var(--primary);
      margin-bottom: 12px;
      font-size: 1.2rem;
    }
    
    .muted {
      color: var(--muted);
    }
    
    
    .founder-container {
      display: flex;
      gap: 25px;
      align-items: center;
      margin-bottom: 20px;
    }
    
    .founder-img {
      width: 120px;
      height: 120px;
      border-radius: 12px;
      background: linear-gradient(135deg, #f7efe6, #9b7b56ff);
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid var(--primary);
      padding: 5px;
    }
    
    .founder-img img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 8px;
    }
    
    
    ul {
      margin: 0;
      padding-left: 25px;
      color: var(--muted);
    }
    
    li {
      margin-bottom: 8px;
      line-height: 1.5;
    }
    
    
    .btn {
      padding: 12px 24px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: all 0.3s ease;
      border: 2px solid transparent;
      cursor: pointer;
    }
    
    .btn-primary {
      background-color: var(--primary);
      color: white;
    }
    
    .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
    }
    
    
    .form-group {
      margin-bottom: 15px;
    }
    
    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid var(--border);
      border-radius: 6px;
      font-size: 1rem;
      background-color: #f9f9f9;
      transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--primary);
      background-color: white;
    }
    
    .form-group textarea {
      height: 80px;
      resize: vertical;
    }
    
    
    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      text-align: center;
      border: 1px solid #c3e6cb;
    }
    
    
    .footer {
      background-color: #a38d53;
      border-top: 2px solid var(--border);
      padding: 30px 0 20px;
      margin-top: 40px;
    }
    
    .footer .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }
    
   
    @media (max-width: 768px) {
      .header .container {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .nav {
        justify-content: center;
      }
      
      .founder-container {
        flex-direction: column;
        text-align: center;
      }
      
      .footer .container {
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="container">
      <div class="brand">
        <div><img src='image\logo.png' width="50px0;" alt="Kongkon Choya Logo" onerror="this.style.display='none'"></div>
        <div>
          <div style="font-weight:800">Kongkon Choya</div>
          <div style="font-size:12px;color:var(--muted)">About</div>
        </div>
      </div>
      <nav class="nav">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="product.php">Bangles</a>
        <a href="collections.php">Antique Jewels</a>
        <a href="about.php">About</a>
      </nav>
    </div>
  </header>

  <main class="about">
    <section>
      <h2>My Story</h2>
      <p style="color:var(--muted)">
        This space is a reflection of my journey—a collection of moments, ideas, and creations that define who I am. 
        It all started from a simple desire to preserve traditional craftsmanship while creating modern, wearable art 
        that tells a story. Each piece is meticulously handcrafted, blending ancient techniques with contemporary design.
      </p>
    </section>

    <section>
      <div class="founder-container">
        <div class="founder">
        </div>
        <div>
          <h3>Founder: Lima Akter Badhon</h3>
          <div style="color:var(--muted); margin-bottom: 10px;">Small start, big goals.</div>
          <p style="color:var(--muted); line-height: 1.6;">
            Passionate about preserving traditional jewelry-making techniques while infusing modern aesthetics. 
            With years of experience in antique jewelry restoration and contemporary design.
          </p>
        </div>
      </div>

      <div>
        <h4>What we offer</h4>
        <ul>
          <li><strong>Authentication & Certification:</strong> Guaranteed authenticity for all antique pieces</li>
          <li><strong>Classy & Trendy:</strong> Modern interpretations of traditional jewelry</li>
          <li><strong>Appraisals & Consignment:</strong> Professional valuation services</li>
          <li><strong>Custom insured shipping:</strong> Safe delivery worldwide</li>
          <li><strong>Handmade Excellence:</strong> Each piece crafted with precision and care</li>
          <li><strong>Personalized Service:</strong> Custom designs and consultations</li>
        </ul>
      </div>
    </section>

    <section>
      <h4>Visit / Contact</h4>
      <p style="color:var(--muted); margin-bottom: 20px;">
        By appointment only to ensure personalized attention and service.<br>
        • Email: <?php echo SITE_EMAIL; ?><br>
        • Phone: <?php echo SITE_PHONE; ?><br>
        • Address: Dhaka, Bangladesh (By appointment)
      </p>

      <?php if(isset($_SESSION['success_message'])): ?>
        <div class="success-message">
          <?php 
          echo $_SESSION['success_message']; 
          unset($_SESSION['success_message']);
          ?>
        </div>
      <?php endif; ?>

      <div style="background: var(--bg); padding: 20px; border-radius: 10px; border: 1px solid var(--border);">
        <h4 style="margin-bottom: 15px;">Book an Appointment</h4>
        <form method="POST">
          <div class="form-group">
            <input type="text" name="name" placeholder="Your Name" required>
          </div>
          <div class="form-group">
            <input type="email" name="email" placeholder="Your Email" required>
          </div>
          <div class="form-group">
            <input type="date" name="appointment_date" required>
          </div>
          <div class="form-group">
            <textarea name="message" placeholder="Special Requirements (Optional)"></textarea>
          </div>
          <button type="submit" name="appointment_submit" class="btn btn-primary">
            Book Appointment
          </button>
        </form>
      </div>
    </section>

    <section>
      <h4>Our Philosophy</h4>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
        <div style="text-align: center; padding: 20px; background: var(--bg); border-radius: 10px;">
          <div style="font-size: 2rem; margin-bottom: 10px;">🎨</div>
          <h5 style="margin-bottom: 10px;">Artistic Integrity</h5>
          <p style="color: var(--muted); font-size: 0.9rem;">Every piece tells a story of craftsmanship</p>
        </div>
        <div style="text-align: center; padding: 20px; background: var(--bg); border-radius: 10px;">
          <div style="font-size: 2rem; margin-bottom: 10px;">⚡</div>
          <h5 style="margin-bottom: 10px;">Modern Sensibility</h5>
          <p style="color: var(--muted); font-size: 0.9rem;">Traditional meets contemporary design</p>
        </div>
        <div style="text-align: center; padding: 20px; background: var(--bg); border-radius: 10px;">
          <div style="font-size: 2rem; margin-bottom: 10px;">💎</div>
          <h5 style="margin-bottom: 10px;">Quality Assurance</h5>
          <p style="color: var(--muted); font-size: 0.9rem;">Finest materials and craftsmanship</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div>
        <strong>Hand made Bangles and Antique Jewels</strong>
        <div style="margin-top:8px;color:var(--muted)">
          ইতিহাসের ছাপ স্মরণে রেখে, নিজের হাতে যত্নসহ আধুনিক ছোঁয়া দেওয়াই আমাদের মূল লক্ষ্য।
        </div>
      </div>
      <div style="text-align:right">
        <small class="muted">© 2025 Hand made Bangles and Antique Jewels</small><br>
        <small class="muted">Contact: <?php echo SITE_EMAIL; ?></small>
      </div>
    </div>
  </footer>
</body>
</html>