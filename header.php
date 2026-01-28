<header class="bg-[#0b1020] border-b border-white/10">
  <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
    
    <!-- Logo -->
    <a href="index.php" class="text-2xl font-extrabold text-emerald-400">
      Kain
    </a>

    <!-- Navigation -->
    <nav class="flex items-center gap-6">
      <?php if (isset($_SESSION['user_id'])): ?>
        
        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'donor'): ?>
          <!-- Donor links -->
          <a href="donation_form.php" class="nav-link text-white/80 hover:text-white transition">Donate Food</a>
          <a href="mydonations.php" class="nav-link text-white/80 hover:text-white transition">My Donations</a>
        
        <?php elseif (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'recipient'): ?>
          <!-- Recipient links -->
          <a href="search.php" class="nav-link text-white/80 hover:text-white transition">Find Food</a>
          <a href="myclaims.php" class="nav-link text-white/80 hover:text-white transition">My Claims</a>
        <?php endif; ?>

        <!-- Logout always shown if logged in -->
        <a href="logout.php" class="nav-link text-white/80 hover:text-white transition">Logout</a>

      <?php else: ?>
        <!-- Guest links -->
        <a href="login.php" class="nav-link text-white/80 hover:text-white transition">Login</a>
        <a href="signup.php" class="nav-link text-white/80 hover:text-white transition">Sign Up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
