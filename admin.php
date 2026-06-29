<?php
session_start();
require 'db.php'; 

// 1. SECURITY CHECK
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// ==========================================
// 2. PROCESS DATABASE SUBMISSIONS (CART INGREDIENTS)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $calories = $_POST['calories'];

    $sql = "INSERT INTO ingredients (name, category, price, calories, is_active) VALUES ('$name', '$category', '$price', '$calories', 1)";
    if ($conn->query($sql) === TRUE) {
        $message = "<p style='color: green;'>✅ DB Ingredient added successfully!</p>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_item'])) {
    $id = $_POST['ingredient_id'];
    $sql = "DELETE FROM ingredients WHERE ingredient_id = '$id'";
    if ($conn->query($sql) === TRUE) {
        $message = "<p style='color: green;'>🗑️ DB Item deleted successfully!</p>";
    }
}

// ==========================================
// 3. PROCESS XML SUBMISSIONS (CATALOG FEED)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_xml'])) {
    // Load the existing XML file
    $xml = simplexml_load_file('nutrition.xml');
    
    // Create the new item block
    $newItem = $xml->addChild('item');
    $newItem->addChild('name', htmlspecialchars($_POST['xml_name']));
    $newItem->addChild('category', htmlspecialchars($_POST['xml_category']));
    $newItem->addChild('description', htmlspecialchars($_POST['xml_desc']));
    $newItem->addChild('calories', htmlspecialchars($_POST['xml_cal']));
    $newItem->addChild('benefits', htmlspecialchars($_POST['xml_ben']));
    
    // We use DOMDocument here just to make the XML file format cleanly with indents
    $dom = new DOMDocument('1.0');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    
    // Save it back to the server, overwriting the old file
    $dom->save('nutrition.xml');

    $message = "<p style='color: green;'>✅ Signature Bowl added to XML Catalog!</p>";
}

// Fetch DB items
$ingredients = $conn->query("SELECT * FROM ingredients ORDER BY category, name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Oats To Go</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .admin-container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow-x: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; border-bottom: 2px solid #ffcc00; padding-bottom: 10px; margin-bottom: 20px; }
        .btn-logout { background: #333; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .grid-container { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 30px; }
        .form-panel { background: #f9f9f9; padding: 20px; border-radius: 5px; border: 1px solid #ddd; flex: 1 1 300px; }
        .form-panel input, .form-panel select, .form-panel textarea { padding: 10px; margin: 5px 0 15px 0; width: 100%; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-add { padding: 10px 20px; background: #ffcc00; font-weight: bold; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .btn-delete { background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="header">
        <h1>🛠️ Admin Control Panel</h1>
        <div>
            <span>Welcome, <strong><?php echo $_SESSION['username']; ?></strong>!</span>
            <a href="logout.php" class="btn-logout" style="margin-left: 15px;">Logout</a>
        </div>
    </div>

    <?php echo $message; ?>

    <div class="grid-container">
        <div class="form-panel" style="border-top: 4px solid #28a745;">
            <h3>🛒 Add to Builder (Database)</h3>
            <p style="font-size: 0.8em; color: #666;">Adds checkboxes to the builder page.</p>
            <form method="POST" action="">
                <input type="text" name="name" placeholder="Item Name" required>
                <select name="category" required>
                    <option value="addon">Add-On</option>
                    <option value="crunch">Crunch</option>
                    <option value="base">Base</option>
                </select>
                <input type="number" name="price" placeholder="Price (PHP)" required>
                <input type="number" name="calories" placeholder="Calories" required>
                <button type="submit" name="add_item" class="btn-add">Add to Database</button>
            </form>
        </div>

        <div class="form-panel" style="border-top: 4px solid #007bff;">
            <h3>📖 Add Signature Bowl (XML Feed)</h3>
            <p style="font-size: 0.8em; color: #666;">Writes directly to the nutrition.xml file.</p>
            <form method="POST" action="">
                <input type="text" name="xml_name" placeholder="Bowl Name (e.g., Berry Blast)" required>
                <input type="text" name="xml_category" placeholder="Category (e.g., Signature Bowl)" required>
                <input type="number" name="xml_cal" placeholder="Total Calories" required>
                <textarea name="xml_desc" placeholder="Delicious description..." rows="2" required></textarea>
                <textarea name="xml_ben" placeholder="Health benefits..." rows="2" required></textarea>
                <button type="submit" name="add_xml" class="btn-add">Inject into XML</button>
            </form>
        </div>
    </div>

    <h3>📋 Current Database Ingredients (Builder)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price (PHP)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $ingredients->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['ingredient_id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                    <td><?php echo strtoupper($row['category']); ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td>
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="ingredient_id" value="<?php echo $row['ingredient_id']; ?>">
                            <button type="submit" name="delete_item" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>