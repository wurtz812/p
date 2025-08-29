<?php
// login_process.php
session_start();
include 'connection.php';
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE username = ?");
    if(!$stmt){
      die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0){
        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();
        if(password_verify($password, $hashed_password)){
            $_SESSION['user_id'] = $user_id;
            header("location: product.php");
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "User not found.";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Login</title>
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
      margin-top: 165px;
      padding: 50px;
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
  <link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"></head>
<body class="bg-light">
  <!-- Navbar (Header) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="products.php">MyShop</a>
    <div class="ms-3">
      <span class="navbar-text text-white me-2">
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container">
<div class="row justify-content-center mt-5">
<div class="col-md-4">
<div class="card p-4 shadow">
<h3 class="text-center">Login</h3>
<?php if(isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="POST">
  <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" required></div>
  <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
  <button type="submit" class="btn btn-dark btn-block">Login</button>
  <p class="text-center mt-2"><a href="register.html">Create Account</a></p>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<script src="./js/bootstrap.bundle.min.js"></script>
</div></div></div></div></body>
<footer class="bg-dark text-white text-center py-3">
    <div class="container">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> MyShop. All Rights Reserved.</p>
    </div>
</footer></html>