<?php
require 'db.php';
require 'flash.php';
session_start();

//Role-based access check: only donors can access
if ($_SESSION['user_type'] !== 'donor') {
    header("Location: index.php?error=notallowed");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO donations (user_id, food_type, quantity, description, zip_code, available_until, refrigeration) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['food_type'],
        $_POST['quantity'],
        $_POST['description'],
        $_POST['zip_code'],
        $_POST['available_until'],
        isset($_POST['refrigeration']) ? 1 : 0
    ]);
    set_flash("Donation posted successfully!");
    header("Location: index.php");
    exit;
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donate Food - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-3xl mx-auto mt-12 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">Donate Food</h2>
  <form method="POST" class="space-y-6">
    <div>
      <label class="block mb-2">Food Type</label>
      <input type="text" name="food_type" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Quantity</label>
      <input type="number" name="quantity" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Description</label>
      <textarea name="description" required 
                class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"></textarea>
    </div>
    <div>
      <label class="block mb-2">ZIP Code</label>
      <input type="text" name="zip_code" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Available Until</label>
      <input type="date" name="available_until" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div class="flex items-center gap-2">
      <input type="checkbox" name="refrigeration" id="refrigeration" 
             class="h-4 w-4 text-emerald-500 border-white/20 rounded"/>
      <label for="refrigeration">Requires refrigeration</label>
    </div>
    <button type="submit" 
            class="w-full py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">
      Post Donation
    </button>
  </form>
</div>
</body>
</html>
