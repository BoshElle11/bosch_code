<?php 
include 'db.php'; 

// 1. HANDLE ADD PRODUCT
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stocks = $_POST['stocks'];
    $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));

    $sql = "INSERT INTO shop_product (product_name, product_image, price, stocks) 
            VALUES ('$name', '$image', '$price', '$stocks')";
    mysqli_query($conn, $sql);
    header("Location: admin.php");
}

// 2. HANDLE UPDATE PRODUCT
if (isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stocks = $_POST['stocks'];
    
    if (!empty($_FILES['image']['tmp_name'])) {
        $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
        $sql = "UPDATE shop_product SET product_name='$name', product_image='$image', price='$price', stocks='$stocks' WHERE product_id=$id";
    } else {
        $sql = "UPDATE shop_product SET product_name='$name', price='$price', stocks='$stocks' WHERE product_id=$id";
    }
    
    mysqli_query($conn, $sql);
    header("Location: admin.php");
}

// 3. HANDLE DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM shop_product WHERE product_id=$id");
    header("Location: admin.php");
}

// 4. FETCH EDIT DATA
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM shop_product WHERE product_id=$id");
    $edit_data = mysqli_fetch_assoc($res);
}

// 5. FETCH ALL PRODUCTS
$result = mysqli_query($conn, "SELECT * FROM shop_product");
$total_items = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rice Shower Shop Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #0d0d1a; 
            color: #ffffff;
            margin: 0;
            padding: 0;
        }

		/* --- NAVIGATION WITH HOVER EFFECTS --- */
.main-nav {
    background-color: #3b1e54; 
    position: sticky;
    top: 0;                /* REQUIRED: This makes it stay at the top */
    z-index: 1000;         /* Ensures it stays above the page content */
    display: flex;
    justify-content: space-between;
    height: 45px;          /* Adjusted height to match the slim pic 2 */
    padding: 0 40px;       /* Set vertical padding to 0 to respect the 45px height */
    align-items: center;
    border-bottom: 2px solid #5a2d82;
    box-sizing: border-box; /* Ensures the border doesn't add extra height */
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

/* Hover underline animation */
.nav-links a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -5px;
    left: 0;
    background-color: #b388ff;
    transition: width 0.3s ease;
}

.nav-links a:hover::after {
    width: 100%;
}

.nav-links a:hover, .nav-icons a:hover {
    color: #b388ff;
}

        /* Main Content Container */
        .admin-content {
            padding: 40px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            border-bottom: 2px solid #5f27cd;
            display: inline-block;
            padding-bottom: 10px;
            color: #a29bfe;
            font-size: 24px;
        }

        .main-container {
            display: flex;
            gap: 25px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: #1a1a2e; 
            padding: 25px;
            border: 1px solid #3d1a5b;
            width: 340px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: bold;
            color: #a29bfe;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .form-group input {
            padding: 10px;
            border: 1px solid #3d1a5b;
            border-radius: 4px;
            background-color: #0d0d1a;
            color: white;
        }

        .button-row {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .btn-register { background-color: #2ecc71; } 
        .btn-update { background-color: #5f27cd; }   
        .btn-cancel { background-color: #485460; }

        /* Table Styling */
        .table-section { flex: 1; }

        .search-container {
            display: flex;
            margin-bottom: 15px;
            background: #1a1a2e;
            border: 1px solid #3d1a5b;
            border-radius: 4px;
        }

        .search-container input {
            flex: 1;
            padding: 12px;
            background: transparent;
            border: none;
            color: white;
            outline: none;
        }

        .btn-search {
            background-color: #5f27cd;
            color: white;
            border: none;
            padding: 0 25px;
            cursor: pointer;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1a1a2e;
            border: 1px solid #3d1a5b;
        }

        th {
            background-color: #3d1a5b; 
            color: #ffffff;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            border: 1px solid #2d3436;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border: 1px solid #3d1a5b;
            text-align: center;
            font-size: 14px;
        }

        .prod-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border: 1px solid #3d1a5b;
            border-radius: 4px;
        }

        .action-links a {
            text-decoration: none;
            font-weight: bold;
            margin: 0 10px;
            font-size: 13px;
        }
        .edit-link { color: #a29bfe; }
        .remove-link { color: #ff7675; }

        tr:hover { background-color: #252545; }
    </style>
</head>
<body>
   <nav class="main-nav">
        <div class="nav-links">
            <a href="trainingWEB.php">Home</a>
            <a href="about.html" class="active">About</a>
            <a href="contact-us.html">Contact Us</a>
            <a href="#">Shop</a>
            <a href="admin.php">Admin</a>
        </div>
        <div class="shop-title">UMA-MUSUME RICE SHOWER SHOP</div>
        <div class="nav-icons">
            <a href="#"><i class="fa-regular fa-user"></i> Profile</a>
            <a href="#"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
        </div>
    </nav>

<div class="admin-content">
    <div class="header-section">
        <h2>Inventory Management (Total: <?php echo $total_items; ?>)</h2>
    </div>

    <div class="main-container">
        <div class="sidebar">
            <form action="" method="POST" enctype="multipart/form-data">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="product_id" value="<?php echo $edit_data['product_id']; ?>">
                    <p style="color: #a29bfe; font-size: 12px; margin-bottom: 15px;">Editing Mode: <?php echo $edit_data['product_name']; ?></p>
                <?php endif; ?>

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" value="<?php echo $edit_data['product_name'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>Price (₱)</label>
                    <input type="number" step="0.01" name="price" value="<?php echo $edit_data['price'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" name="stocks" value="<?php echo $edit_data['stocks'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" accept="image/*" <?php echo $edit_data ? '' : 'required'; ?>>
                </div>

                <div class="button-row">
                    <?php if ($edit_data): ?>
                        <button type="submit" name="update_product" class="btn btn-update">Update</button>
                        <a href="admin.php" class="btn btn-cancel">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_product" class="btn btn-register">Register</button>
                        <button type="button" class="btn btn-update" style="opacity:0.4; cursor:default;">Update</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-section">
            <div class="search-container">
                <input type="text" placeholder="Search Inventory items...">
                <button class="btn-search">Search</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stocks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <img src="data:image/jpeg;base64,<?php echo base64_encode($row['product_image']); ?>" class="prod-img">
                        </td>
                        <td><?php echo $row['product_name']; ?></td>
                        <td style="color: #2ecc71; font-weight: bold;">₱<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['stocks']; ?></td>
                        <td class="action-links">
                            <a href="?edit=<?php echo $row['product_id']; ?>" class="edit-link">Edit</a>
                            <a href="?delete=<?php echo $row['product_id']; ?>" class="remove-link" onclick="return confirm('Confirm deletion?')">Remove</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>