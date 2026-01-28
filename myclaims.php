<?php
require 'db.php';
session_start();

// Role-based access check: only recipients can access
if ($_SESSION['user_type'] !== 'recipient') {
    header("Location: index.php?error=notallowed");
    exit;
}

include 'header.php';

$user_id = $_SESSION['user_id'];

// Fetch all claims for this user
$stmt = $pdo->prepare("SELECT c.claimed_at, d.food_type, d.quantity, d.description, d.zip_code, u.first_name, u.last_name
                       FROM claims c
                       JOIN donations d ON c.donation_id = d.id
                       JOIN users u ON d.user_id = u.id
                       WHERE c.user_id = ?
                       ORDER BY c.claimed_at DESC");
$stmt->execute([$user_id]);
$claims = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Claims - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-4xl mx-auto mt-12 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">My Claimed Donations</h2>

  <?php if (count($claims) > 0): ?>
    <div class="space-y-4">
      <?php foreach ($claims as $claim): ?>
        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
          <strong class="text-emerald-400"><?php echo htmlspecialchars($claim['food_type']); ?></strong>  
          (<?php echo htmlspecialchars($claim['quantity']); ?> units)<br>
          <?php echo htmlspecialchars($claim['description']); ?><br>
          Donor: <?php echo htmlspecialchars($claim['first_name'] . " " . $claim['last_name']); ?><br>
          ZIP: <?php echo htmlspecialchars($claim['zip_code']); ?><br>
          Claimed at: <?php echo htmlspecialchars($claim['claimed_at']); ?><br>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-white/70">You haven’t claimed any donations yet.</p>
  <?php endif; ?>
</div>
</body>
</html>
