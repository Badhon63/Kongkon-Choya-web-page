<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Collections — Hand Made Bangles and Antique Jewels</title>
  <style>
    <?php
   
    session_start();
    
    $site_email = "limaakterbadhon9@gmail.com";
    $site_phone = "+8801686404446";
    
   
    $antique_collections = [
        [
            'name' => 'ঝুমকা',
            'description' => 'Golden Antique Earring',
            'image' => 'image\product(27).png',
            'price' => '৳ 200'
        ],
        [
            'name' => 'স্বর্ণলতা',
            'description' => 'worked by golden antique and Pearl',
            'image' => 'image\product(24).jpeg',
            'price' => '৳ 600'
        ],
        [
            'name' => 'আংটি',
            'description' => 'Antique ring',
            'image' => 'image\product (10).jpeg',
            'price' => '৳ 300'
        ],
        [
            'name' => 'অলঙ্কার',
            'description' => 'Antique Necklace set',
            'image' => 'image/product(32).png',
            'price' => '৳ 400'
        ],
        [
            'name' => 'কানের দুল',
            'description' => 'Golden Antique Earring',
            'image' => 'image\product(31).png',
            'price' => '৳ 300'
        ],
        [
            'name' => 'গলার হার',
            'description' => 'work by kundan',
            'image' => 'image\product(30).png',
            'price' => '৳ 400'
        ],
    ];
    ?>
    
    :root {
      --muted: #666;
      --primary: #a38d53;
      --primary-dark: #8b4513;
      --card: #fff;
      --bg: #f9f5f0;
      --text: #5c4b37;
      --border: #d6c7a8;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Roboto, Arial, sans-serif;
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
      background-color: rgba(202, 180, 180, 0.75);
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
      background-color: rgba(163, 141, 83, 0.1);
    }
    
    
    main {
      flex: 1;
      padding: 40px 0;
    }
    
   
    .collections-hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto 40px;
      padding: 0 20px;
      flex-wrap: wrap;
      gap: 20px;
    }
    
    .collections-hero h2 {
      font-size: 2.2rem;
      color: var(--primary);
      margin-bottom: 10px;
    }
    
    .collections-hero p {
      color: var(--muted);
      font-size: 1.1rem;
      max-width: 600px;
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
    
  
    .grid.cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    .collection-card {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      border: 1px solid var(--border);
      text-align: center;
      cursor: pointer;
    }
    
    .collection-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    .collection-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-bottom: 2px solid var(--border);
    }
    
    .collection-card h3 {
      padding: 20px 20px 10px;
      font-size: 1.3rem;
      color: var(--text);
    }
    
    .meta {
      padding: 0 20px 15px;
      color: var(--muted);
      line-height: 1.5;
      font-size: 0.95rem;
    }
    
    .price {
      padding: 0 20px 20px;
      color: var(--primary);
      font-weight: bold;
      font-size: 1.2rem;
    }
    
  
    .order-button {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 50px;
      padding: 15px 25px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      z-index: 1000;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .order-button:hover {
      background-color: var(--primary-dark);
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }
    
    
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      z-index: 2000;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    
    .modal.active {
      display: flex;
    }
    
    .modal-content {
      background-color: white;
      padding: 30px;
      border-radius: 15px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.3);
      position: relative;
    }
    
    .modal h2 {
      margin-bottom: 20px;
      color: var(--primary);
      text-align: center;
    }
    
    .form-group {
      margin-bottom: 15px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
      color: var(--text);
    }
    
    .form-group input,
    .form-group select,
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
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--primary);
      background-color: white;
    }
    
    .form-group textarea {
      height: 100px;
      resize: vertical;
    }
    
    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 25px;
    }
    
    .btn-secondary {
      background-color: #eee;
      color: #333;
      border: none;
      padding: 12px 24px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }
    
    .btn-secondary:hover {
      background-color: #ddd;
    }
    
    .close-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--muted);
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: background-color 0.3s;
    }
    
    .close-btn:hover {
      background-color: #f0f0f0;
    }
    
   
    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      border: 1px solid #c3e6cb;
      display: none;
    }
    
    .success-message.active {
      display: block;
    }
    
    .success-icon {
      font-size: 48px;
      color: #28a745;
      margin-bottom: 15px;
    }
    
    
    .footer {
      background-color: #a38d53;
      border-top: 2px solid var(--border);
      padding: 30px 0 20px;
      margin-top: 40px;
      color: white;
    }
    
    .footer .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }
    
    .footer .muted {
      color: rgba(255, 255, 255, 0.8);
    }
    
    @media (max-width: 768px) {
      .collections-hero {
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }
      
      .header .container {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .nav {
        justify-content: center;
      }
      
      .grid.cards {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
      }
      
      .footer .container {
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }
      
      .order-button {
        padding: 12px 20px;
        font-size: 1rem;
        bottom: 20px;
        right: 20px;
      }
    }
    
    @media (max-width: 480px) {
      .grid.cards {
        grid-template-columns: 1fr;
      }
      
      .collections-hero h2 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="container">
      <div class="brand">
        <div class="logo">
          <img src='image\logo.png' alt="Kongkon Choya Logo" onerror="this.style.display='none'">
        </div>
        <div>
          <div style="font-weight:800">Kongkon Choya</div>
          <div style="font-size:12px;color:var(--muted)">Collections</div>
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
    <section class="collections-hero">
      <div style="max-width:740px">
        <h2 style="margin:0">Curated Collections</h2>
        <p style="color:var(--muted)">Stories in metal and stone — wearable art from every era. Discover our exquisite antique jewelry collections.</p>
      </div>
      <div>
        <a class="btn btn-primary" href="shop.php">Browse All</a>
      </div>
    </section>

    <section>
      <div class="grid cards">
        <?php foreach ($antique_collections as $product): ?>
          <div class="collection-card" onclick="selectProduct('<?php echo $product['name']; ?>', '<?php echo $product['price']; ?>')">
            <img src='<?php echo $product['image']; ?>' alt='<?php echo $product['name']; ?>' onerror="this.src='noimage.jpg'">

            <h3><?php echo $product['name']; ?></h3>
            <p class="meta"><?php echo $product['description']; ?></p>
            <div class="price"><?php echo $product['price']; ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div>
        <strong>Hand Made Bangles and Antique Jewels</strong>
        <div style="margin-top:8px;" class="muted">Curated with care • সযত্নে সংগৃহীত</div>
      </div>
      <div style="text-align:right">
        <small class="muted">Email: <?php echo $site_email; ?></small><br>
        <small class="muted">Phone: <?php echo $site_phone; ?></small>
      </div>
    </div>
  </footer>
 
  </script>
</body>
</html>