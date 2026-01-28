<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logout - Kain</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1020] text-white flex items-center justify-center h-screen">

<div class="bg-white/5 border border-white/10 rounded-2xl p-8 max-w-md text-center">
  <h2 class="text-3xl font-extrabold mb-4">You’ve been logged out</h2>
  <p class="text-white/70 mb-6">Thank you for being part of Kain. See you again soon!</p>
  <a href="index.php" class="px-6 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 font-semibold">Return to Home</a>
</div>

</body>
</html>
