<?php
require 'db.php';
session_start();

//Role-based access check: only recipients can access
if ($_SESSION['user_type'] !== 'recipient') {
    header("Location: index.php?error=notallowed");
    exit;
}

include 'header.php';

$donations = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $zip = $_POST['zip_code'];
    $stmt = $pdo->prepare("SELECT d.*, u.first_name, u.last_name 
                           FROM donations d 
                           JOIN users u ON d.user_id = u.id 
                           WHERE d.zip_code = ? AND d.available_until >= CURDATE()");
    $stmt->execute([$zip]);
    $donations = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Find Food - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-3xl mx-auto mt-12 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">Find Food</h2>
  <form method="POST" class="space-y-6">
    <div>
      <label class="block mb-2">Enter ZIP Code</label>
      <input type="text" name="zip_code" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <button type="submit" class="w-full py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">Search</button>
  </form>

  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <h3 class="text-xl font-bold mt-8 mb-4">Available Donations</h3>
    <?php if (count($donations) > 0): ?>
      <div class="space-y-4">
        <?php foreach ($donations as $donation): ?>
          <div class="bg-white/5 border border-white/10 rounded-xl p-4">
            <strong class="text-emerald-400"><?php echo htmlspecialchars($donation['food_type']); ?></strong>  
            (<?php echo htmlspecialchars($donation['quantity']); ?> units)<br>
            <?php echo htmlspecialchars($donation['description']); ?><br>
            Donor: <?php echo htmlspecialchars($donation['first_name'] . " " . $donation['last_name']); ?><br>
            ZIP: <?php echo htmlspecialchars($donation['zip_code']); ?><br>
            Available until: <?php echo htmlspecialchars($donation['available_until']); ?><br>
            <?php if ($donation['refrigeration']): ?>
              <em>Requires refrigeration</em><br>
            <?php endif; ?>

            <form method="POST" action="claim.php" class="mt-3">
              <input type="hidden" name="donation_id" value="<?php echo $donation['id']; ?>">
              <button type="submit" 
                      class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm">
                Claim
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="mt-4 text-red-400">No donations found in this ZIP code.</p>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
