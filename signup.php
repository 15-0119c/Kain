<?php
require 'db.php';
require 'flash.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $user_type  = $_POST['user_type']; // donor or recipient

    // Insert new user with role
    $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, user_type) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$first_name, $last_name, $email, $password, $user_type]);

    set_flash("Account created successfully! Please log in.");
    header("Location: login.php");
    exit;
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

<div class="max-w-md mx-auto mt-20 bg-white/5 border border-white/10 rounded-2xl p-8">
  <h2 class="text-3xl font-extrabold mb-6">Create Account</h2>
  <form method="POST" class="space-y-6">
    <div>
      <label class="block mb-2">First Name</label>
      <input type="text" name="first_name" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
    <div>
      <label class="block mb-2">Last Name</label>
      <input type="text" name="last_name" required 
             class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white"/>
    </div>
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
    <div>
      <label class="block mb-2">Role</label>
      <select name="user_type" required 
              class="w-full bg-white/5 border border-white/15 rounded-lg px-4 py-3 text-white">
        <option value="donor">Donor</option>
        <option value="recipient">Recipient</option>
      </select>
    </div>
    <button type="submit" 
            class="w-full py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">
      Sign Up
    </button>
  </form>
</div>
</body>
</html>
