<?php
session_start();
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kain - Fighting Food Waste</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white">

  <!--  Hero Section -->
  <section class="max-w-5xl mx-auto text-center mt-20">
    <h1 class="text-5xl font-extrabold mb-6">Fighting Food Waste, Feeding Communities</h1>
    <p class="text-lg text-white/80 mb-8">
      Kain connects surplus food from restaurants and stores to people and organizations who need it —
      reducing waste and tackling hunger, together.
    </p>
    <div class="flex justify-center gap-6">
      <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'donor'): ?>
        <!-- Donor buttons -->
        <a href="donation_form.php" class="px-6 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">Donate Food</a>
        <a href="mydonations.php" class="px-6 py-3 rounded-lg bg-blue-500 hover:bg-blue-600 font-semibold">My Donations</a>
      <?php elseif (isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'recipient'): ?>
        <!-- Recipient buttons -->
        <a href="search.php" class="px-6 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">Find Food</a>
        <a href="myclaims.php" class="px-6 py-3 rounded-lg bg-blue-500 hover:bg-blue-600 font-semibold">My Claims</a>
      <?php else: ?>
        <!-- Guest button -->
        <a href="signup.php" class="px-6 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">Get Started</a>
      <?php endif; ?>
    </div>
  </section>

  <!--  Optional extra content -->
  <section class="max-w-4xl mx-auto mt-16 text-center text-white/70">
    <h2 class="text-2xl font-bold mb-4">How It Works</h2>
    <p>
      Donors list surplus food, recipients claim what they need, and together we reduce waste while feeding communities.
    </p>
  </section>

</body>
</html>
