<?php include __DIR__ . "/../client/inc/header.php" ?>

<!-- Updated container for better centering and full height -->
<div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-blue-50 to-white">
  <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg">
    <?php
    // session_start();
    if(!empty($_SESSION['errors'])) :
    ?>
    <!-- Improved error message styling -->
    <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-700">
      <p class="font-semibold mb-2">Please fix the following errors:</p>
      <ul class="list-disc pl-5 space-y-1">
        <?php foreach ($_SESSION['errors'] as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php unset($_SESSION['errors']); endif;?>
    
    <!-- Enhanced title with blue color and better spacing -->
    <h2 class="text-center text-3xl font-bold mb-2 text-blue-700">
      Welcome Back
    </h2>
    <p class="text-center text-gray-600 mb-8 text-sm">
      Sign in to your account to continue
    </p>

    <form action="BuyMatch/login" method="POST" class="space-y-5">
      
      <!-- Improved email input styling -->
      <div>
        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
          Email address
        </label>
        <input
          id="email"
          type="email"
          name="email"
          required
          autocomplete="email"
          placeholder="Enter your email"
          class="block w-full rounded-md border border-gray-300 px-4 py-3 text-sm 
                 placeholder-gray-400 transition-colors
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
        />
      </div>

      <!-- Improved password input styling -->
      <div>
        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
          Password
        </label>
        <input
          id="password"
          type="password"
          name="password"
          required
          autocomplete="current-password"
          placeholder="Enter your password"
          class="block w-full rounded-md border border-gray-300 px-4 py-3 text-sm 
                 placeholder-gray-400 transition-colors
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
        />
      </div>

      <!-- Enhanced button styling with better hover state -->
      <button
        type="submit"
        name="login"
        class="w-full rounded-md bg-blue-600 px-4 py-3 
               text-sm font-semibold text-white transition-all duration-200
               hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
               active:scale-95"
      >
        Sign in
      </button>
    </form>

    <!-- Improved signup link styling -->
    <div class="mt-6 text-center">
      <p class="text-gray-600 text-sm">
        Don't have an account?
        <a href="/BuyMatch/register" class="text-blue-600 font-semibold hover:text-blue-700 hover:underline transition-colors">
          Create one now
        </a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../client/inc/footer.php" ?>
