<?php
require 'db.php';

$zip = isset($_GET['zip_code']) ? $_GET['zip_code'] : '';

if ($zip) {
    $stmt = $pdo->prepare("SELECT * FROM donations WHERE zip_code = ? AND available_until >= CURDATE()");
    $stmt->execute([$zip]);
} else {
    $stmt = $pdo->query("SELECT * FROM donations WHERE available_until >= CURDATE()");
}

$donations = $stmt->fetchAll();

foreach ($donations as $donation) {
    echo "<div class='card-hover'>";
    echo "<h3>" . htmlspecialchars($donation['food_type']) . "</h3>";
    echo "<p>" . htmlspecialchars($donation['description']) . "</p>";
    echo "<p>ZIP: " . htmlspecialchars($donation['zip_code']) . "</p>";
    echo "<p>Available until: " . htmlspecialchars($donation['available_until']) . "</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Find Food - Kain</title>
  <link rel="stylesheet" href="Kain.css">
</head>
<body class="hero-gradient">
  <div class="glass card-hover" style="max-width:500px; margin:50px auto; padding:20px; border-radius:8px;">
    <h2>Find Food</h2>
    <form method="GET" action="find_food.php">
      <label>Enter ZIP Code</label>
      <input type="text" name="zip_code" class="ring-focus"><br><br>
      <button type="submit" style="background:var(--brand-2); color:white; padding:10px 20px; border:none; border-radius:4px;">Search</button>
    </form>

    <hr>
    <!-- Results will be displayed here by PHP -->
    <?php
    require 'db.php';
    $zip = isset($_GET['zip_code']) ? $_GET['zip_code'] : '';
    if ($zip) {
        $stmt = $pdo->prepare("SELECT * FROM donations WHERE zip_code = ? AND available_until >= CURDATE()");
        $stmt->execute([$zip]);
    } else {
        $stmt = $pdo->query("SELECT * FROM donations WHERE available_until >= CURDATE()");
    }
    $donations = $stmt->fetchAll();
    foreach ($donations as $donation) {
        echo "<div class='glass card-hover' style='margin:10px; padding:10px; border-radius:6px;'>";
        echo "<h3>" . htmlspecialchars($donation['food_type']) . "</h3>";
        echo "<p>" . htmlspecialchars($donation['description']) . "</p>";
        echo "<p>ZIP: " . htmlspecialchars($donation['zip_code']) . "</p>";
        echo "<p>Available until: " . htmlspecialchars($donation['available_until']) . "</p>";
        echo "</div>";
    }
    ?>
  </div>
</body>
</html>
