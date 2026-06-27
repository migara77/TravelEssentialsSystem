<?php
session_start();
include('db_connection.php');

// Check if order_id is passed
if (!isset($_GET['order_id'])) {
    header('Location: cart.php');
    exit;
}

$orderId = $_GET['order_id'];

// Get the order details from the database
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

// Get the order items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">

<!-- Confirmation Page -->
<div class="container mx-auto p-8 mt-12 bg-white rounded-lg shadow-lg max-w-lg">
    <h2 class="text-3xl font-semibold text-center text-green-600 mb-6">Order Confirmation</h2>

    <div class="space-y-4">
        <p><strong>Order ID:</strong> <?php echo $order['order_id']; ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p><strong>Shipping Address:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
        <p><strong>Total Price:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
    </div>

    <h3 class="text-2xl font-semibold text-gray-800 mt-8">Order Items:</h3>
    <ul class="space-y-4 mt-4">
        <?php foreach ($orderItems as $item): ?>
            <li class="flex justify-between items-center">
                <p><?php echo htmlspecialchars($item['package_id']); ?></p>
                <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                <p>Price: $<?php echo number_format($item['price'], 2); ?></p>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="mt-8 text-center">
        <a href="index.php" class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700">Back to Home</a>
    </div>
</div>

</body>
</html>
