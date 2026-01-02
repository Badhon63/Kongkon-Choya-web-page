<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kongkon Choya - Hand Made Bangles & Antique Jewels</title>
  <style>
    <?php
    
    session_start();
    
    
    define('SITE_EMAIL', 'limaakterbadhon9@gmail.com');
    define('SITE_PHONE', '+8801686404446');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_submit'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $appointment_date = htmlspecialchars($_POST['appointment_date']);
        $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
        
       
       
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
    
   
    $success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
    unset($_SESSION['success_message']);
    ?>
    
    :root {
      --muted:black;
      --primary: #a38d53ff;
      --primary-dark: brown;
      --card: #db9b9b;
      --bg:  #f9f5f0;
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
      gap: 50px;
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
    
  
    .hero {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    .hero-card {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      border: 1px solid var(--border);
    }
    
    .hero-card h1 {
      font-size: 2.2rem;
      color: var(--primary);
      margin-bottom: 15px;
      line-height: 1.3;
    }
    
    .hero-card > p {
      color: var(--muted);
      margin-bottom: 20px;
      font-size: 1.1rem;
    }
  
  
    .btn {
      padding: 12px 24px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }
    
    .btn-primary {
      background-color: var(--primary);
      color: white;
    }
    
    .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
    }
    
    .btn-ghost {
      border: 2px solid brown;
      color: brown;
      background: transparent;
    }
    
    .btn-ghost:hover {
      background-color: brown;
      color: white;
      transform: translateY(-2px);
    }
   
    .grid.cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    
    .card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      border: 1px solid var(--border);
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-bottom: 2px solid var(--border);
    }
    
    .card h3 {
      padding: 15px 15px 5px;
      font-size: 1.1rem;
    }
    
    .meta {
      padding: 0 15px;
      color: var(--muted);
      font-size: 0.9rem;
    }
    
    .price {
      padding: 0 15px 15px;
      color: var(--primary);
      font-weight: bold;
      font-size: 1.1rem;
    }
    
    
    .sidebar-card {
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      border: 1px solid var(--border);
    }
    
    .sidebar-card h3 {
      color: var(--primary);
      margin-bottom: 10px;
    }
    
    .sidebar-card p {
      color: var(--muted);
      margin-bottom: 15px;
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
    
    .muted {
      color: var(--muted);
    }
    
 
    @media (max-width: 768px) {
      .hero {
        grid-template-columns: 1fr;
        gap: 25px;
      }
      
      .header .container {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .nav {
        justify-content: center;
      }
      
      .hero-card {
        padding: 20px;
      }
      
      .hero-card h1 {
        font-size: 1.8rem;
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
        <div><img src='image\logo.png' width="100px" alt="Kongkon Choya Logo" onerror="this.style.display='none'"></div>
        <div>
          <div style="font-weight:800">Kongkon Choya</div>
          <div style="font-size:12px;color:var(--muted)">Aesthetic • Authentic • Hand made</div>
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

  <main>
    <section class="hero">
      <div class="hero-card">
        <h1>Hosto Bunon — created hand made bangles, antique jewellery</h1>
        <p>Authentic handmade jewelry — where tradition meets trend. Discover bangles, earrings, and ornaments crafted with care and soul.</p>
        
        <div style="display:flex; gap:10px; margin-top:12px;">
          <a class="btn btn-primary" href="shop.php">Browse Collection</a>
          <a class="btn btn-ghost" href="collections.php">See Curated Sets</a>
        </div>

        <div style="margin-top:20px;">
          <h4 style="margin:0 0 8px 0">Featured pieces</h4>
          <div class="grid cards">
            <div class="card">
              <img src='image\product (14).jpeg'width="220px0;" alt="">
              <h3>Bangles</h3>
              <div class="meta"> worked by Kundan and yarn</div>
              <div class="price">৳ 800</div>
            </div>

            <div class="card">
               <img src='image\product (16).jpeg'width="220px0;" alt="">
              <h3>Antique Jewels </h3>
              <div class="meta">Antique Necklace</div>
              <div class="price">৳500</div>
            </div>

            <div class="card">
             <img src='image\product (2).jpeg'width="220px0;" alt="">
              <h3>Earring</h3>
              <div class="meta"> wored by Kundan and stone</div>
              <div class="price">৳150</div>
            </div>

            <div class="card">
              <img src='image\product (5).jpeg'width="220px0;" alt="">
              <h3>Ring</h3>
              <div class="meta">Kundan</div>
              <div class="price">৳ 100</div>
            </div>
            <div class="card">
              <img src='image\product(29).png'width="220px0;" alt="">
              <h3>Bangles</h3>
              <div class="meta"> worked by Georgette cloths </div>
              <div class="price">৳ 200</div>
            </div>
            <div class="card">
              <img src='image\product(28).png'width="220px0;" alt="">
              <h3>Antique Jewels </h3>
              <div class="meta"> Golden Antique Necklace</div>
              <div class="price">৳ 400</div>
            </div>
          </div>
        </div>
      </div>

      <aside style="align-self:start">
        <div class="sidebar-card">
          <h3 style="margin:0 0 8px 0">Visit My Atelier</h3>
          <p style="margin:0 0 12px;color:var(--muted)">Appointment-only viewings available. Expert appraisals & restoration.</p>
      <div>
        <a class="btn btn-primary" href="shop.php">Order</a>
      </div>
          </form>
        </div>
      </aside>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div>
        <strong>Kongkon Choya</strong>
        <div style="margin-top:8px;color:var(--muted)">© 2025 Hand made Bangles and Antique Jewels • All rights reserved</div>
      </div>
      <div style="text-align:right">
        <small class="muted">Need help? <br> email: <?php echo SITE_EMAIL; ?></small>
      </div>
    </div>
  </footer>
</body>
</html>