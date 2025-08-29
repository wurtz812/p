<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// get user_id
$userStmt = $conn->prepare("SELECT user_id FROM users WHERE username=?");
$userStmt->bind_param("s", $_SESSION['username']);
$userStmt->execute();
$userResult = $userStmt->get_result();
if ($userResult->num_rows == 0) {
    die("User not found.");
}
$userRow = $userResult->fetch_assoc();
$user_id = $userRow['user_id'];
$userStmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['quantity']) || empty($_POST['quantity'])) {
        die("No products selected.");
    }

    $quantities = $_POST['quantity'];

    // create new order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, created_at) VALUES (?, NOW())");
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    foreach ($quantities as $product_id => $qty) {
        $qty = intval($qty);
        if ($qty > 0) {
            // get price
            $pstmt = $conn->prepare("SELECT price FROM products WHERE product_id=?");
            $pstmt->bind_param("i", $product_id);
            $pstmt->execute();
            $pstmt->bind_result($price);
            $pstmt->fetch();
            $pstmt->close();

            // insert order item
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            if (!$stmt) die("Prepare failed: " . $conn->error);
            $stmt->bind_param("iiid", $order_id, $product_id, $qty, $price);
            $stmt->execute();
            $stmt->close();
        }
    }

    echo "<p>Order placed successfully!</p>";
    echo '<p><a href="products.php">Back to Products</a></p>';
}
