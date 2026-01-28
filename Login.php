<?php
require 'db.php';
require 'flash.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user by email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // ✅ Set both user_id and user_type in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['user_type']; // donor or recipient

        set_flash("Welcome back, " . htmlspecialchars($user['first_name']) . "!");
        header("Location: index.php");
        exit;
    } else {
        set_flash("Invalid email or password.", "error");
    }
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-md mx-auto mt-20 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">Login</h2>
  <form method="POST" class="space-y-6">
    <div>
      <label class="block mb-2">Email</label>
      <input type="email" name="email" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Password</label>
      <input type="password" name="password" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <button type="submit" 
            class="w-full py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">
      Login
    </button>
  </form>
</div>
</body>
</html>
