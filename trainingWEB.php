<?php
include 'db.php';
$sql = "SELECT * FROM shop_product";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMA-MUSUME RICE SHOWER SHOP</title>
    <link href="./assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="carousel.css" rel="stylesheet" />
    
    <style>
        body {
            background: linear-gradient(135deg, #FBFBF9 0%, #ECEBFF 35%, #DAD8FF 65%, #FBFBF9 100%);
            color: black;
            margin: 0;
        }

        /* --- NAVIGATION --- */
        .main-nav {
            background-color: #3b1e54; 
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            height: 45px;
            padding: 0 40px;
            align-items: center;
            border-bottom: 2px solid #5a2d82;
            box-sizing: border-box;
        }

        .shop-title {
            color: #d1b3ff;
            font-weight: 900;
            font-size: 14px;
            text-transform: uppercase;
        }

        .nav-links a, .nav-icons a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 600;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a:hover, .nav-icons a:hover {
            color: #b388ff;
        }

        /* ===== SHOP GRID ===== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .product-card {
            width: 100%;
            padding: 20px;
            background: linear-gradient(180deg, #4E5180, #2E1A47);
            border-radius: 12px;
            box-shadow: 0 0 10px black;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
        }

        .product-img-holder {
            width: 100%;
            height: 250px;
            overflow: hidden;
            margin-bottom: 15px;
            background-color: #FBFBF9;
            border-radius: 10px;
        }

        .product-img-holder img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
        }

        .product-card p { color: #FBFBF9; }

        .cart-btn, .buy-btn {
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cart-btn { background: #FCDFFF; color: #2E1A47; }
        .buy-btn { background: #b8b6ff; color: #2E1A47; margin-left: 6px; }

        /* HERO CAROUSEL */
        #myCarousel { height: 80vh; }
        #myCarousel .carousel-inner, #myCarousel .carousel-item { height: 100%; }
        #myCarousel .carousel-item img { width: 100%; height: 100%; object-fit: cover; }
/*Footer*/
.footer {
  background: #0b0b1a;;
  color: #ddd;
  padding: 40px 0 0;
  margin-top: 0; /*IMPORTANT */
}

.footer-container {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  padding: 0 20px;
  gap: 20px;
}

.footer-section h3, 
.footer-section h4 {
  margin-bottom: 15px;
  color: #fff;
}

.footer-section a {
  display: block;
  color: #bbb;
  text-decoration: none;

  transition: 0.2s;
}

.footer-section a:hover {
  color: #fff;
  transform: translateX(5px);
}

.footer-bottom {
  text-align: center;
  padding: 15px;
  background: #111;
  margin-top: 20px;
  font-size: 14px;
  color: #aaa;
}
    </style>
</head>
<body>

    <nav class="main-nav">
        <div class="nav-links">
            <a href="trainingWEB.php">Home</a>
            <a href="about.html">About</a>
			<a href="contact-us.html">Contact Us</a>
            <a href="trainingWEB.php">Shop</a>
            <a href="admin.php">Admin</a>
        </div>
        <div class="shop-title">UMA-MUSUME RICE SHOWER SHOP</div>
        <div class="nav-icons">
            <a href="javascript:void(0)" onclick="openCart()">
                <i class="fa-solid fa-cart-shopping"></i> Cart (<span id="cart-count">0</span>)
            </a>
        </div>
    </nav>

    <body>
  <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="ROAD-TO-THE-TOP.webp" alt="">
            <div class="container">
             
            </div>
          </div>
          <div class="carousel-item">
           <img src="rice-shower-vampire.webp" alt="">
            <div class="container">
              <div class="carousel-caption">
               
              </div>
            </div>
          </div>
          <div class="carousel-item">
             <img src="rice-and-haru-together.png" alt="">
            <div class="container">
              
            </div>
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

    <div class="product-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($product = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-img-holder">
                        <img src="showimage.php?id=<?php echo $product['product_id']; ?>" alt="Product">
                    </div>
                    <p><strong><?php echo $product['product_name']; ?></strong></p>
                    <p style="color: #00ffcc;">₱<?php echo number_format($product['price'], 2); ?></p>
                    <p><small>Stocks Available: <?php echo $product['stocks'];?></small></p>
                    
                    <div class="btn-group">
                        <button class="cart-btn" onclick="addToCart('<?php echo $product['product_id']; ?>', '<?php echo addslashes($product['product_name']); ?>', <?php echo $product['price']; ?>, 'showimage.php?id=<?php echo $product['product_id']; ?>')">
                            Add to cart
                        </button>
                        <button class="buy-btn" onclick="openModal('<?php echo $product['product_id']; ?>', '<?php echo addslashes($product['product_name']); ?>', <?php echo $product['price']; ?>, 'showimage.php?id=<?php echo $product['product_id']; ?>')">
                            Buy Now
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; width:100%;">No products available.</p>
        <?php endif; ?>
    </div>

    <div id="cart-sidebar" style="position: fixed; top: 0; right: -400px; width: 350px; height: 100%; background: #2E1A47; color: white; box-shadow: -5px 0 15px rgba(0,0,0,0.5); transition: 0.3s; z-index: 9999; padding: 20px; box-sizing: border-box; overflow-y: auto;">
        <h2 style="color:#b388ff; border-bottom: 2px solid #3b1e54; padding-bottom: 10px; margin-top: 0;">Your Cart</h2>
        <div id="cart-items-container" style="min-height: 50px;"></div>
        <div style="margin-top:20px; padding-top:15px; border-top:2px solid #3b1e54;">
            <h4>Total: <span style="color:#00ffcc;">₱<span id="cart-sidebar-total">0.00</span></span></h4>
            <button onclick="closeCart()" style="width:100%; background:#ff4d4d; border:none; color:white; padding: 12px; border-radius:8px; cursor:pointer; font-weight:bold; margin-top: 10px;">Close</button>
        </div>
    </div>

    <div id="purchaseModal" style="display:none; position:fixed; z-index:10002; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.8); overflow-y: auto;">
        <div style="background:white; margin:5% auto; padding:20px; width:320px; border-radius:10px; color:black; position: relative;">
            <h3 style="text-align: center; color: #3b1e54;">Purchase Product</h3>
            <div style="width: 100%; height: 120px; background: #f8f8f8; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                <img id="modalProductImage" src="" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
            <p>Item: <strong id="modalName"></strong></p>
            <p>Price: ₱<span id="modalPrice"></span></p>
            <div style="display: flex; align-items: center; gap: 10px; margin: 10px 0;">
                <span>Qty:</span>
                <button type="button" onclick="changeQty(-1)">-</button>
                <input type="number" id="modalQty" value="1" min="1" oninput="updateTotal()" style="width:50px; text-align:center;">
                <button type="button" onclick="changeQty(1)">+</button>
            </div>
            <div style="background: #e9f7ef; padding: 10px; border-radius: 5px; text-align: center;">
                <span>Total Price:</span><br>
                <strong style="color:#28a745; font-size: 1.3em;">₱<span id="modalTotal"></span></strong>
            </div>
            <button onclick="confirmPurchase()" style="width:100%; background:#28a745; color:white; border:none; padding:12px; margin-top:10px; border-radius:5px; font-weight: bold; cursor:pointer;">Confirm Purchase</button>
            <button onclick="closeModal()" style="width:100%; background:none; border:none; color:#666; padding:8px; cursor:pointer; text-decoration: underline;">Cancel</button>
        </div>
    </div>

       <footer class="footer">
  <div class="footer-container">

    <div class="footer-section">
      <h3>Uma-Musume Shop</h3>
      <p>Your trusted Website for Rice Shower Dedicated</p>
    </div>

    <div class="footer-section">
      <h4>Quick Links</h4>
      <a href="#">Home</a>
      <a href="#">Shop</a>
      <a href="about.html">About</a>
      <a href="contact-us.html">Contact</a>
    </div>

    <div class="footer-section">
      <h4>Follow Us</h4>
      <a href="#">Facebook</a>
      <a href="#">Instagram</a>
      <a href="#">Twitter</a>
    </div>

    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    let cart = []; 
    let currentId, currentPrice;

    function openCart() { document.getElementById('cart-sidebar').style.right = "0"; }
    function closeCart() { document.getElementById('cart-sidebar').style.right = "-400px"; }

    function addToCart(id, name, price, image) {
        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.qty += 1;
        } else {
            cart.push({ id, name, price: parseFloat(price), image, qty: 1 });
        }
        openCart();
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const totalElement = document.getElementById('cart-sidebar-total');
        const navCount = document.getElementById('cart-count');
        let html = ''; let total = 0; let count = 0;

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.qty;
            total += itemTotal; count += item.qty;
            html += `
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:15px; background:rgba(255,255,255,0.05); padding:10px; border-radius:8px; border-left: 3px solid #b388ff;">
                    <img src="${item.image}" style="width:50px; height:50px; background:white; border-radius:5px; object-fit:contain;">
                    <div style="flex-grow:1;">
                        <p style="margin:0; font-size:12px; color:white;">${item.name} (x${item.qty})</p>
                        <strong style="color:#00ffcc;">₱${itemTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</strong>
                    </div>
                    <button onclick="cart.splice(${index},1); renderCart();" style="color:#ff4d4d; background:none; border:none; cursor:pointer; font-size:20px;">&times;</button>
                </div>`;
        });

        if (cart.length > 0) {
            html += `
                <button onclick="checkoutCart()" style="width:100%; background:#28a745; color:white; border:none; padding:12px; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px; margin-bottom:10px;">
                    <i class="fa-solid fa-bag-shopping"></i> Checkout All
                </button>`;
        }

        container.innerHTML = html || '<p style="text-align:center; opacity:0.5; margin-top:20px;">Your cart is empty</p>';
        totalElement.innerText = total.toLocaleString(undefined, {minimumFractionDigits: 2});
        if(navCount) navCount.innerText = count;
    }

    function checkoutCart() {
        if (cart.length === 0) return;
        if (!confirm("Are you sure you want to purchase all items in your cart?")) return;

        const updates = cart.map(item => {
            return fetch('update_stock.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + item.id + '&qty=' + item.qty
            });
        });

        Promise.all(updates).then(() => {
            alert("All items purchased successfully!");
            cart = []; renderCart(); location.reload(); 
        });
    }

    function openModal(id, name, price, imageSrc) {
        currentId = id;
        currentPrice = parseFloat(price); 
        document.getElementById('modalName').innerText = name;
        document.getElementById('modalPrice').innerText = currentPrice.toFixed(2);
        document.getElementById('modalQty').value = 1;
        document.getElementById('modalProductImage').src = imageSrc;
        updateTotal();
        document.getElementById('purchaseModal').style.display = 'block';
    }

    function closeModal() { document.getElementById('purchaseModal').style.display = 'none'; }

    function changeQty(n) {
        let q = document.getElementById('modalQty');
        let val = (parseInt(q.value) || 0) + n;
        if(val >= 1) { q.value = val; updateTotal(); }
    }

    function updateTotal() {
        let q = document.getElementById('modalQty').value;
        let total = (q < 1) ? 0 : q * currentPrice;
        document.getElementById('modalTotal').innerText = total.toLocaleString(undefined, {minimumFractionDigits: 2});
    }

    function confirmPurchase() {
        let qty = document.getElementById('modalQty').value;
        fetch('update_stock.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + currentId + '&qty=' + qty
        }).then(() => {
            alert("Purchase Successful!");
            location.reload(); 
        });
    }

    window.onclick = function(e) {
        if (e.target == document.getElementById('purchaseModal')) closeModal();
    }
    </script>
</body>
</html>