<?php
session_start();
require 'db.php';

// Security: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for this specific user, sorting by newest first
// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT order_id, total_amount, details, created_at FROM orders WHERE user_id = ? ORDER BY order_id DESC");

// Graceful error handling if the prepare statement fails
if ($stmt === false) {
    die("Error preparing database query: " . $conn->error . ". Please ensure the 'orders' table has a 'details' column.");
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$history_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Oats To Go</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="history-body">

    <!-- THE NAVBAR -->
    <nav class="top-nav">
        <div class="nav-left">
            <span class="hamburger" onclick="toggleSidebar()">&#9776;</span>
            <div class="logo-circle">
                <img src="logo.png" alt="Oats To Go Logo" class="actual-logo">
            </div>
            <ul class="nav-links">
                <li><a href="index.php">HOME</a></li>
                <li><a href="index.php#menu">SIGNATURES</a></li>
                <li><a href="missdg.php#about">ABOUT</a></li>
                <li><a href="missdg.php#contact">CONTACT</a></li>
                <li><a href="missdg.php#sdg">SDG</a></li>
            </ul>
        </div>
        <ul class="nav-right">
            <li><a href="history.php">HISTORY</a></li>
            <li><a href="logout.php">LOGOUT</a></li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar">
        <span class="close-menu" onclick="toggleSidebar()">&times;</span>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="history.php">HISTORY</a>
            <a href="logout.php">LOGOUT</a>
        <?php else: ?>
            <a href="login.php">LOGIN</a>
        <?php endif; ?>
    </div>

    <!-- MAIN ORDER HISTORY SECTION -->
    <main class="history-page">
        <h1 class="history-title">Order History</h1>

        <div class="history-wrapper">
            <?php if ($history_result->num_rows > 0): ?>
                <?php while($row = $history_result->fetch_assoc()): ?>
                    <?php
                    // 1. Unpack the JSON Details from the Database
                    $details = json_decode($row['details'], true);
                    
                    // 2. Set defaults just in case older orders don't have details yet
                    $base_bowl = isset($details['base_bowl']) ? $details['base_bowl'] : 'Legacy Order';
                    $addons = isset($details['addons']) ? $details['addons'] : [];
                    ?>
                    <div class="history-row">
                        
                        <div class="history-col-left">
                            Order #<?php echo $row['order_id']; ?>
                        </div>
                        
                        <div class="history-col-center">
                            <span style="font-weight: 600; color: var(--oats-dark-green);">
                                <?php echo strtoupper(htmlspecialchars($base_bowl)); ?>
                            </span><br>
                            
                            <?php 
                            if (!empty($addons)) {
                                foreach ($addons as $name => $qty) {
                                    echo htmlspecialchars($qty) . "X " . strtoupper(htmlspecialchars($name)) . "<br>";
                                }
                            } else {
                                echo "NO EXTRA ADD-ONS<br>";
                            }
                            ?>
                            
                            <span style="color: #4A6B4D; font-weight: 700; margin-top: 8px; display: inline-block;">
                                COMPLETED
                            </span>
                        </div>
                        
                        <div class="history-col-right">
                            ₱<?php echo number_format($row['total_amount'], 2); ?>
                        </div>
                        
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No orders yet!</h3>
                    <p style="margin-bottom: 20px; color: var(--oats-text-muted);">Looks like you haven't built any oat bowls. Let's fix that!</p>
                    <a href="index.php" class="btn-solid" style="padding: 12px 30px; text-decoration: none; border-radius: 30px;">Start Building</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function toggleSidebar() { document.getElementById("sidebar").classList.toggle("active"); }
    </script>
</body>
</html>