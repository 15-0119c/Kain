<?php
require 'db.php';
session_start();

// Only donors can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: index.php?error=notallowed");
    exit;
}

$id = $_GET['id'] ?? null;
$donation = null;

if ($id) {
    // Editing: fetch donation
    $stmt = $pdo->prepare("SELECT * FROM donations WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $donation = $stmt->fetch();

    if (!$donation) {
        header("Location: mydonations.php");
        exit;
    }
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel'])) {
        header("Location: mydonations.php");
        exit;
    }

    if ($id) {
        // Update existing donation
        $stmt = $pdo->prepare("UPDATE donations 
            SET food_type=?, quantity=?, unit=?, description=?, zip_code=?, available_until=?, refrigeration=? 
            WHERE id=? AND user_id=?");
        $stmt->execute([
            $_POST['food_type'],
            $_POST['quantity'],
            $_POST['unit'],
            $_POST['description'],
            $_POST['zip_code'],
            $_POST['available_until'],
            isset($_POST['refrigeration']) ? 1 : 0,
            $id,
            $_SESSION['user_id']
        ]);
    } else {
        // Insert new donation
        $stmt = $pdo->prepare("INSERT INTO donations 
            (user_id, food_type, quantity, unit, description, zip_code, available_until, refrigeration) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            $_POST['food_type'],
            $_POST['quantity'],
            $_POST['unit'],
            $_POST['description'],
            $_POST['zip_code'],
            $_POST['available_until'],
            isset($_POST['refrigeration']) ? 1 : 0
        ]);
    }

    header("Location: mydonations.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $id ? "Edit Donation" : "New Donation"; ?> - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-md mx-auto mt-12 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">
    <?php echo $id ? "Edit Donation" : "New Donation"; ?>
  </h2>
  <form method="POST" class="space-y-6">
    <div>
      <label class="block mb-2">Food Type</label>
      <input type="text" name="food_type" value="<?php echo htmlspecialchars($donation['food_type'] ?? ''); ?>" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Quantity</label>
      <div class="flex gap-3">
        <input type="number" name="quantity" value="<?php echo htmlspecialchars($donation['quantity'] ?? ''); ?>" required 
               class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
        <select name="unit" required 
                class="bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white">
          <option value="" disabled <?php echo empty($donation['unit']) ? 'selected' : ''; ?>>Select unit...</option>
          <option value="pieces" <?php if (($donation['unit'] ?? '') === 'pieces') echo 'selected'; ?>>Pieces</option>
          <option value="kilos" <?php if (($donation['unit'] ?? '') === 'kilos') echo 'selected'; ?>>Kilos</option>
          <option value="grams" <?php if (($donation['unit'] ?? '') === 'grams') echo 'selected'; ?>>Grams</option>
        </select>
      </div>
    </div>
    <div>
      <label class="block mb-2">Description</label>
      <textarea name="description" required 
                class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"><?php echo htmlspecialchars($donation['description'] ?? ''); ?></textarea>
    </div>
    <div>
      <label class="block mb-2">ZIP Code</label>
      <input type="text" name="zip_code" value="<?php echo htmlspecialchars($donation['zip_code'] ?? ''); ?>" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Available Until</label>
      <input type="date" name="available_until" value="<?php echo htmlspecialchars($donation['available_until'] ?? ''); ?>" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div class="flex items-center gap-2">
      <input type="checkbox" name="refrigeration" id="refrigeration" <?php if (!empty($donation['refrigeration'])) echo 'checked'; ?> 
             class="h-4 w-4 text-emerald-500 border-white/20 rounded"/>
      <label for="refrigeration">Requires refrigeration</label>
    </div>
    <div class="flex gap-4">
      <button type="submit" 
              class="w-full py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">
        Save
      </button>
      <button type="submit" name="cancel" 
              class="w-full py-3 rounded-lg bg-gray-500 hover:bg-gray-600 font-semibold">
        Cancel
      </button>
    </div>
  </form>
</div>

</body>
</html>
