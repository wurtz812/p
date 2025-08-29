<?php
session_start();
include 'connection.php';
if (!isset($_SESSION['username'])) header("Location: login.php");

$username = $_SESSION['username'];
$userResult = $conn->query("SELECT user_id, role FROM users WHERE username='$username'");
if (!$userResult) {
    die("Query failed: " . $conn->error);
}
$userRow = $userResult->fetch_assoc();

$user_id = $userRow['user_id'];
$user_role = $userRow['role']; 

// Search filter
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $productsResult = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%'");
} else {
    $productsResult = $conn->query("SELECT * FROM products");
}

// Admin posting new product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_product']) && $user_role == 'admin') {
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);

    if ($name != "" && $price > 0) {
        $insert = $conn->query("INSERT INTO products (name, price) VALUES ('$name', '$price')");
        if ($insert) {
            echo "<div class='alert alert-success text-center mt-3'>✅ Product posted successfully!</div>";
            $productsResult = $conn->query("SELECT * FROM products");
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>❌ Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning text-center mt-3'>⚠️ Please enter valid product name and price.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    body { background: #d85496ff; }
    .main-box { max-width: 800px; margin: auto; }
        * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif
      line-height: 1.6;
      background-color: skyblue;
    }

    header {
      background-color: rgba(0,0,0,0.7);
      padding: 100%;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }

    header h1 {
      font-size: 2.5rem;
      color: #00ffcc;
      letter-spacing: 1px;
    }

    nav {
      margin-top: 10px;
      font-weight: bold;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #fff;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #00ffcc;
    }

    .hero {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 80px 20px;
      text-align: center;
    }

    .hero h2 {
      font-size: 3rem;
      margin-bottom: 20px;
      color: #fff;
    }

    .hero p {
      max-width: 600px;
      margin-bottom: 30px;
      color: #eee;
    }

    .btn {
      background-color: #ff;
      color: #000;
      padding: 15px 30px;
      border: blue;
      border-radius: 30px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #00e6b3;
    }

    footer {
      margin-top: 28px;
      padding: 20px;
      background-color: #d89797ff;
      text-align: center;
      font-size: 0.9rem;
      color: #26e2b3ff;
    }

    @media (max-width: 768px) {
      .hero h2 {
        font-size: 2rem;
      }

      .btn {
        padding: 12px 25px;
        font-size: 1rem;
        border: 4px;
      }
    }

  </style>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body style="bacground-color: gray;">

<!-- Navbar (Header) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="products.php">MyShop</a>
    <form class="d-flex ms-auto" method="get" action="products.php">
      <input class="form-control me-2" type="search" placeholder="Search products..." name="search" value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-light text-primary" type="submit">Search</button>
    </form>
    <div class="ms-3">
      <span class="navbar-text text-white me-2">
        👋 <?php echo $_SESSION['username']; ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container mt-4 mb-5">
  <div class="main-box">
    <div class="card shadow-sm p-4">

        <?php if($user_role == 'admin'): ?>
        <!-- Admin Post Product -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0 text-primary">Post New Product</h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-2">
                    <input type="hidden" name="post_product" value="1">
                    <div class="col-md-5">
                        <input type="text" name="name" placeholder="Product Name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.01" name="price" placeholder="Price" class="form-control" required>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary">Post</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Product List -->
        <h4 class="mb-3 text-secondary text-center">Available Products</h4>
        <form method="POST" action="place_order.php">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Product</th>
                        <th>Price ($)</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($productsResult->num_rows > 0): ?>
<?php while($product = $productsResult->fetch_assoc()): ?>
<tr>
  <td><?php echo $product['name']; ?></td>
  <td>$<?php echo $product['price']; ?></td>
  <td><input type="number" name="quantity[<?php echo $product['product_id']; ?>]" value="0" min="0" class="form-control"></td>
</tr>
<?php endwhile; ?>

                <?php else: ?>
                  <tr><td colspan="3">No products found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            <div class="text-center">
              <button type="submit" class="btn btn-success">Place Order</button>
            </div>
        </form>

    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    <div class="container">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> MyShop. All Rights Reserved.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<script src="./js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector("form[action='place_order.php']").addEventListener("submit", function(e) {
    let valid = false;
    document.querySelectorAll("input[name^='quantity']").forEach(input => {
        if (parseInt(input.value) > 0) {
            valid = true;
        }
    });
    if (!valid) {
        e.preventDefault();
        alert("⚠️ Please select at least one product before placing order.");
    }
});
</script>

</body>
</html>
