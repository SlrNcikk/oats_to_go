<?php
session_start();
require 'db.php'; // Connect to the database

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Process the Order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart_total'])) {
    
    $user_id = $_SESSION['user_id'];
    $total_amount = $_POST['cart_total'];
    $base_bowl = $_POST['base_bowl'];
    $base_price = $_POST['base_price'];
    $items = isset($_POST['items']) ? $_POST['items'] : [];

    // Create a structured array for the order details
    $order_details = [
        'base_bowl' => $base_bowl,
        'base_price' => $base_price,
        'addons' => array_count_values($items) // Counts occurrences of each addon
    ];
    $details_json = json_encode($order_details);

    // 3. Insert into database
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, details) VALUES (?, ?, ?)");
    if ($stmt === false) {
        die("Error preparing the order query: " . $conn->error);
    }
    $stmt->bind_param("ids", $user_id, $total_amount, $details_json);
    
    if ($stmt->execute()) {
        $order_id = $conn->insert_id; // Get the official Order Number
        $date = date("F j, Y, g:i a"); // Get the current time
?>
        <!-- OUTPUT THE STYLED DIGITAL RECEIPT -->
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Receipt #<?php echo $order_id; ?> - Oats To Go</title>
            <link rel="stylesheet" href="styles.css">
            <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
        </head>
        <body class="checkout-body">

            <!-- NAVBAR -->
            <nav class="top-nav">
                <div class="nav-left">
                    <div class="logo-circle">
                        <img src="logo.png" alt="Oats To Go Logo" class="actual-logo">
                    </div>
                    <ul class="nav-links">
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="index.php#menu">SIGNATURES</a></li>
                        <li><a href="missdg.php#contact">CONTACT</a></li>
                    </ul>
                </div>
                <ul class="nav-right">
                    <li><a href="history.php">HISTORY</a></li>
                    <li><a href="logout.php">LOGOUT</a></li>
                </ul>
            </nav>

            <!-- RECEIPT UI -->
            <main class="checkout-page">
                <div class="receipt-card">
                    
                    <div class="receipt-header">
                        <h1>ORDER CONFIRMED</h1>
                        <p class="receipt-meta">
                            <strong>Order #<?php echo $order_id; ?></strong><br>
                            <?php echo $date; ?><br>
                            Customer: <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </p>
                    </div>

                    <ul class="receipt-items">
                        <li class="receipt-item">
                            <span class="item-name-receipt">1x <?php echo htmlspecialchars($base_bowl); ?></span>
                        </li>
                        <?php foreach ($order_details['addons'] as $name => $qty): ?>
                            <li class="receipt-item">
                                <span class="item-name-receipt"><?php echo htmlspecialchars($qty); ?>x <?php echo htmlspecialchars($name); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="receipt-total">
                        <span>TOTAL</span>
                        <span>₱<?php echo number_format($total_amount, 2); ?></span>
                    </div>

                    <div class="receipt-actions">
                        <button onclick="window.print()" class="btn-outline print-btn">🖨️ PRINT</button>
                        <a href="index.php" class="btn-solid text-center">MAKE ANOTHER</a>
                        <a href="history.php" class="btn-solid-dark text-center">VIEW HISTORY</a>
                    </div>
                    
                </div>
            </main>

        </body>
        </html>
<?php
    } else {
        echo "<p style='text-align:center; margin-top:50px;'>Error saving order: " . $stmt->error . "</p>";
    }
} else {
    // Redirect if accessed directly
    header("Location: index.php");
    exit();
}
?>