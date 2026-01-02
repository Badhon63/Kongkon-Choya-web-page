<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Shop — Hand made Bangles and Antique Jewels</title>
  <style>
    :root {
      --muted: #888;
      --primary: #b8860b;
      --primary-dark: #a5790a;
      --success: #28a745;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI',  Roboto, Arial, sans-serif;
    }
    
    body {
      background-color: #f9f5f0;
      color: #5c4b37;
      line-height: 1.6;
      overflow-x: hidden;
    }
    
    body.modal-open {
      overflow: hidden;
    }
    
    .container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 18px;
    }
    
    .header {
      background-color:rgba(202, 180, 180, 0.75);
      border-bottom: 1px solid #e0d6c8;
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    
    .header .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .brand {
      display: flex;
      align-items: center;
      gap: px;
    }
    
    .nav {
      display: flex;
      gap: 20px;
    }
    
    .nav a {
      text-decoration: none;
      color: #5c4b37;
      font-weight: 500;
      transition: color 0.3s;
    }
    
    .nav a:hover {
      color: var(--primary);
    }
    
    .grid.cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 20px;
      margin-top: 25px;
    }
    
    .card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.12);
    }
    
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    
    .card h3 {
      padding: 12px 15px 5px;
      font-size: 1.1rem;
    }
    
    .card .price {
      padding: 0 15px 15px;
      color: var(--primary);
      font-weight: bold;
      font-size: 1.1rem;
    }
    
    .footer {
      background-color: #a38d53;
      border-top: 1px solid #e0d6c8;
      padding: 25px 0;
      margin-top: 40px;
    }
    
    .footer .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .muted {
      color: var(--muted);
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
    }
    
    .order-button:hover {
      background-color: var(--primary-dark);
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }
    
    .order-button:active {
      transform: translateY(1px);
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
      align-items: flex-start;
      padding: 20px;
      overflow-y: auto;
    }
    
    .modal.active {
      display: flex;
    }
    
    .modal-content {
      background-color: white;
      padding: 30px;
      border-radius: 12px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      margin: 40px auto;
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
      font-weight: 500;
      color: #5c4b37;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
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
    
    .btn {
      padding: 12px 25px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s;
      font-size: 1rem;
    }
    
    .btn-primary {
      background-color: var(--primary);
      color: white;
    }
    
    .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
    }
    
    .btn-secondary {
      background-color: #eee;
      color: #333;
    }
    
    .btn-secondary:hover {
      background-color: #ddd;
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
      animation: fadeIn 0.5s ease-in;
    }
    
    .success-icon {
      font-size: 48px;
      color: var(--success);
      margin-bottom: 15px;
    }
    
    /* Order Summary */
    .order-summary {
      background-color: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      border-left: 4px solid var(--primary);
    }
    
    .order-summary h3 {
      color: var(--primary);
      margin-bottom: 15px;
      text-align: center;
    }
    
    .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      padding-bottom: 8px;
      border-bottom: 1px solid #eee;
    }
    
    .summary-item:last-child {
      border-bottom: none;
      font-weight: bold;
      color: var(--primary);
    }
    
    /* Close Button */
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
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes bounce {
      0%, 20%, 53%, 80%, 100% {
        transform: translate3d(0,0,0);
      }
      40%, 43% {
        transform: translate3d(0,-8px,0);
      }
      70% {
        transform: translate3d(0,-4px,0);
      }
      90% {
        transform: translate3d(0,-2px,0);
      }
    }
    
    .bounce {
      animation: bounce 1s ease infinite;
    }
    
    
    @media (max-width: 768px) {
      .header .container {
        flex-direction: column;
        gap: 15px;
      }
      
      .nav {
        flex-wrap: wrap;
        justify-content: center;
      }
      
      .footer .container {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .order-button {
        padding: 12px 20px;
        font-size: 1rem;
        bottom: 20px;
        right: 20px;
      }
      
      .modal-content {
        padding: 20px;
        margin: 20px auto;
      }
      
      .modal {
        padding: 10px;
      }
      
      .form-actions {
        flex-direction: column;
      }
      
      .btn {
        width: 100%;
      }
    }
    
    @media (max-width: 480px) {
      .grid.cards {
        grid-template-columns: 1fr;
      }
      
      .modal-content {
        width: 95%;
        padding: 15px;
      }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="container">
      <div class="brand">
        <div><img src='image/logo.png' width="50px" alt="Logo"></div>
        <div>
          <div style="font-weight:800">Hand made Bangles and Antique Jewels</div>
          <div style="font-size:12px;color:var(--muted)">Shop</div>
        </div>
      </div>
      <nav class="nav">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="product.php">Bengels</a>
        <a href="collections.php">Antique Jewels</a>
        <a href="about.php">About</a>
      </nav>
    </div>
  </header>

  <main style="max-width:1100px; margin:22px auto; padding:0 18px;">
    <div style="display:flex; gap:18px; align-items:center; justify-content:space-between;">
      <h2 style="margin:0">Shop</h2>
      <div style="color:var(--muted)">Showing 8 items</div>
    </div>

    
    <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
      <select style="padding:10px; border-radius:8px; border:1px solid #d3c099">
        <option>All Jewellery</option>
        <option>Bangles</option>
        <option>Antique Necklace set</option>
        <option>kundon rings</option>
        <option>breslates</option>
      </select>
      <select style="padding:10px; border-radius:8px; border:1px solid #dfd1b6">
        <option>Sort: Newest</option>
        <option>Price: Low to High</option>
        <option>Price: High to Low</option>
      </select>
      <input placeholder="Search pieces" style="padding:10px; border-radius:8px; border:1px solid #ebd5c0; min-width:220px" />
    </div>

    <section style="margin-top:18px" class="grid cards">
    
      <a href="product.html" style="text-decoration:none; color:inherit;">
        <div class="card">
          <img src='image\product (1).jpeg' alt="All jewellery">
          <h3>All jewellery</h3>
          <div class="price">On request</div>
        </div>
      </a>

      <div class="card" onclick="selectProduct('Baby Kundan bangles', '200')">
        <img src='image/product (15).jpeg' alt="Baby Kundan bangles">
        <h3>Baby Kundan bangles</h3>
        <div class="price">৳200</div>
      </div>
      
      <div class="card" onclick="selectProduct('Pink Earring', '150')">
        <img src='image/product (4).jpeg' alt="Pink Earring">
        <h3>Pink Earring</h3>
        <div class="price">৳ 150</div>
      </div>
      
      <div class="card" onclick="selectProduct('Antique Necklace', '800')">
        <img src='image/product (13).jpeg' alt="Antique Necklace">
        <h3>Antique Necklace</h3>
        <div class="price">৳ 800</div>
      </div>
      
      <div class="card" onclick="selectProduct('Art Deco Kundan Ring', '200')">
        <img src='image/product (6).jpeg' alt="Art Deco Kundan Ring">
        <h3> Kundan Ring</h3>
        <div class="price">৳ 200</div>
      </div>
      <div class="card" onclick="selectProduct('Antique Necklace2', '300')">
        <img src='image/product (19).jpeg' alt="Antique Necklace2">
        <h3> Antique Necklace2</h3>
        <div class="price">৳ 300</div>
      </div>
      <div class="card" onclick="selectProduct('bangles', '100')">
        <img src='image\product(26).jpeg' alt="bangles">
        <h3> Purple bangle</h3>
        <div class="price">৳ 100</div>
      </div>
       <div class="card" onclick="selectProduct('breslates', '200')">
        <img src='image/product (3).jpeg' alt=" Faules pearl breslates">
        <h3> Faules pearl breslates</h3>
        <div class="price">৳ 200</div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div>
        <strong>Hand made Bangles and Antique Jewels</strong>
        <div style="margin-top:8px;color:var(--muted)">Fine curated pieces</div>
      </div>
      <div style="text-align:right">
        <small class="muted">Contact: limaakterbadhon9@gmail.com</small>
      </div>
    </div>
  </footer>

  <!-- Order Button -->
  <button class="order-button" onclick="openOrderModal()">Order Now</button>

  <!-- Order Modal -->
  <div id="orderModal" class="modal">
    <div class="modal-content">
      <button class="close-btn" onclick="closeOrderModal()">&times;</button>
      
      <!-- Success Message -->
      <div id="successMessage" class="success-message">
        <div class="success-icon">✓</div>
        <h3>Order Confirmed!</h3>
        <p>Thank you for your order. We have received your order details and will contact you shortly for confirmation.</p>
        <div id="orderSummary" class="order-summary" style="display:none;">
          <h4>Order Summary</h4>
          <div id="summaryContent"></div>
        </div>
        <p><strong>Order ID: #<span id="orderId">0000</span></strong></p>
        <p>We'll contact you at <span id="customerEmail"></span> within 24 hours.</p>
      </div>

      <!-- Order Form -->
      <form action="place_order.php" method="POST">
  <div class="form-group">
    <label for="product">Select Product:</label>
    <select id="product" name="product" required>
      <option value="">-- Choose a product --</option>
      <option value="All jewellery">All jewellery</option>
      <option value="Baby Kundan bangles">Baby Kundan bangles</option>
      <option value="Pink Earring">Pink Earring</option>
      <option value="Antique Necklace">Antique Necklace</option>
      <option value="Kundan Ring">Kundan Ring</option>
      <option value="Faules pearl breslates">Faules pearl breslates</option>
       <option value="Antique Necklace2">Antique Necklace 2</option>
       <option value="গোলাপি বানু">গোলাপি বানু</option>
       <option value="নীলাঞ্জনা">নীলাঞ্জনা</option>
       <option value="শুভ্রতা">শুভ্রতা</option>
       <option value="মনোহর">মনোহর</option>
       <option value="রিমঝিম">রিমঝিম</option>
       <option value="করধনী">করধনী</option>
       <option value="গলার হার">গলার হার</option>
       <option value="কানের দুল">কানের দুল</option>
       <option value="অলঙ্কার">অলঙ্কার</option>
       <option value="আংটি">আংটি</option>
       <option value="স্বর্ণলতা">স্বর্ণলতা</option>
       <option value="ঝুমকা">ঝুমকা</option>
    </select>
  </div>

  <div class="form-group">
    <label for="name">Your Name:</label>
    <input type="text" id="name" name="name" required>
  </div>

  <div class="form-group">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
  </div>

  <div class="form-group">
    <label for="phone">Phone:</label>
    <input type="tel" id="phone" name="phone" required>
  </div>

  <div class="form-group">
    <label for="address">Shipping Address:</label>
    <textarea id="address" name="address" required></textarea>
  </div>

  <div class="form-group">
    <label for="quantity">Quantity:</label>
    <input type="number" id="quantity" name="quantity" value="1" min="1" required>
  </div>

  <div class="form-group">
    <label for="message">Special Instructions (optional):</label>
    <textarea id="message" name="message"></textarea>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Place Order</button>
  </div>
</form>


  <script>
   
    function openOrderModal() {
      document.getElementById('orderModal').classList.add('active');
      document.body.classList.add('modal-open');
     
      document.getElementById('orderForm').reset();
      document.getElementById('orderFormContainer').style.display = 'block';
      document.getElementById('successMessage').classList.remove('active');
      document.getElementById('orderSummary').style.display = 'none';
    }
    
    function closeOrderModal() {
      document.getElementById('orderModal').classList.remove('active');
      document.body.classList.remove('modal-open');
    }
    
    function selectProduct(productName, price) {
      document.getElementById('product').value = productName;
      openOrderModal();
    }
    
    
    function generateOrderId() {
      return Math.floor(1000 + Math.random() * 9000);
    }
    
    
    function createOrderSummary(formData) {
      const product = formData.get('product');
      const quantity = formData.get('quantity');
      const price = getProductPrice(product);
      const total = price * quantity;
      
      return `
        <div class="summary-item">
          <span>Product:</span>
          <span>${product}</span>
        </div>
        <div class="summary-item">
          <span>Quantity:</span>
          <span>${quantity}</span>
        </div>
        <div class="summary-item">
          <span>Unit Price:</span>
          <span>৳${price}</span>
        </div>
        <div class="summary-item">
          <span>Total Amount:</span>
          <span>৳${total}</span>
        </div>
      `;
    }
    
  
    function getProductPrice(product) {
      const prices = {
        'All jewellery': 0,
        'Baby Kundan bangles': 200,
        'Pink Earring': 150,
        'Antique Necklace': 800,
        'Art Deco Kundan Ring': 200
      };
      return prices[product] || 0;
    }
    
    
    document.getElementById('orderForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = new FormData(this);
      const orderId = generateOrderId();
      
      
      document.getElementById('orderFormContainer').style.display = 'none';
      document.getElementById('successMessage').classList.add('active');
      document.getElementById('orderId').textContent = orderId;
      document.getElementById('customerEmail').textContent = formData.get('email');
      
     
      document.getElementById('orderSummary').style.display = 'block';
      document.getElementById('summaryContent').innerHTML = createOrderSummary(formData);
      
     
      setTimeout(function() {
        closeOrderModal();
      }, 5000);
    });
    

    window.onclick = function(event) {
      const modal = document.getElementById('orderModal');
      if (event.target === modal) {
        closeOrderModal();
      }
    }
    
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closeOrderModal();
      }
    });
  </script>
</body>
</html>