<?php
require 'db.php';
session_start();

// Only donors can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: index.php?error=notallowed");
    exit;
}

include 'header.php';

$user_id = $_SESSION['user_id'];

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM donations WHERE id = ? AND user_id = ?");
    $stmt->execute([$_POST['delete_id'], $user_id]);
    header("Location: mydonations.php?deleted=1");
    exit;
}

// Fetch all donations by this donor
$stmt = $pdo->prepare("SELECT * FROM donations WHERE user_id = ? ORDER BY available_until DESC");
$stmt->execute([$user_id]);
$donations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Donations - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-4xl mx-auto mt-12 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">My Donations</h2>

  <!-- Success banners -->
  <?php if (isset($_GET['deleted'])): ?>
    <div class="bg-red-500 text-white text-center py-2 rounded mb-4">
      Donation deleted successfully!
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['updated'])): ?>
    <div class="bg-green-500 text-white text-center py-2 rounded mb-4">
      Donation updated successfully!
    </div>
  <?php endif; ?>

  <?php if (count($donations) > 0): ?>
    <div class="space-y-4">
      <?php foreach ($donations as $donation): ?>
        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
          <strong class="text-emerald-400"><?php echo htmlspecialchars($donation['food_type']); ?></strong>  
          (<?php echo htmlspecialchars($donation['quantity'] . ' ' . $donation['unit']); ?>)<br>
          <?php echo htmlspecialchars($donation['description']); ?><br>
          ZIP: <?php echo htmlspecialchars($donation['zip_code']); ?><br>
          Available until: <?php echo htmlspecialchars($donation['available_until']); ?><br>
          <?php if ($donation['refrigeration']): ?>
            <em>Requires refrigeration</em><br>
          <?php endif; ?>

          <!-- Edit/Delete buttons -->
          <div class="flex gap-3 mt-3">
            <!-- Edit button -->
            <a href="donation_form.php?id=<?php echo $donation['id']; ?>" 
               class="px-4 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm">
              Edit
            </a>

            <!-- Delete button -->
            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this donation?');">
              <input type="hidden" name="delete_id" value="<?php echo $donation['id']; ?>">
              <button type="submit" 
                      class="px-4 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm">
                Delete
              </button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-white/70">You haven’t posted any donations yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
