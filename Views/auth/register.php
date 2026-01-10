<?php include __DIR__ . "/../client/inc/header.php" ?>

<div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-blue-50 to-white py-8 px-4">
  <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg border border-blue-100">
    <?php
    session_start();
    if(!empty($_SESSION['errors'])) :
    ?>
    <!-- improved error message styling with blue accent -->
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
      <div class="font-semibold mb-2">Please fix the following errors:</div>
      <ul class="list-disc pl-5 space-y-1">
        <?php foreach ($_SESSION['errors'] as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php unset($_SESSION['errors']); endif;?>
    
    <!-- enhanced heading with better typography -->
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold text-gray-900 mb-2">
        Create Account
      </h2>
      <p class="text-sm text-gray-600">Join us to book your tickets</p>
    </div>

    <form class="space-y-5" action="BuyMatch/register" method="POST" enctype="multipart/form-data">

      <!-- name -->
      <div>
        <label for="name" class="block text-sm font-semibold text-gray-800 mb-2">
          Full Name
        </label>
        <input
          id="name"
          type="text"
          name="name"
          required
          maxlength="50"
          placeholder="bsar abderrahmane"
          class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
        />
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-semibold text-gray-800 mb-2">
          Email Address
        </label>
        <input
          id="email"
          type="email"
          name="email"
          required
          maxlength="60"
          placeholder="you@example.com"
          class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
        />
      </div>

      <!-- Phone -->
      <div>
        <label for="phone" class="block text-sm font-semibold text-gray-800 mb-2">
          Phone Number
        </label>
        <input
          id="phone"
          type="text"
          name="phone"
          required
          maxlength="60"
          placeholder="+212 673 2172 03"
          class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
        />
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block text-sm font-semibold text-gray-800 mb-2">
          Password
        </label>
        <input
          id="password"
          type="password"
          name="password"
          required
          placeholder="••••••••"
          class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
        />
      </div>

      <!-- Role -->
      <div>
        <label for="role" class="block text-sm font-semibold text-gray-800 mb-2">
          Account Type
        </label>
        <select
          id="role"
          name="role"
          required
          class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors bg-white"
        >
          <option value="">Select your role</option>
          <option value="buyer">Ticket Buyer</option>
          <option value="organizer">Event Organizer</option>
        </select>
      </div>

      <!-- photo -->
      <div>
        <label for="photo" class="block text-sm font-semibold text-gray-800 mb-2">
          Profile Photo
        </label>
        <input
          id="photo"
          type="file"
          name="photo"
          required
          class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100"
        />
      </div>

      <!-- Submit -->
      <button
        type="submit"
        name="register"
        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white
               hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
               transition-colors mt-6 shadow-sm"
      >
        Create Account
      </button>
    </form>

    <!-- improved login link styling -->
    <div class="mt-6 text-center">
      <p class="text-sm text-gray-600">
        Already have an account?
        <a href="/BuyMatch/login" class="font-semibold text-blue-600 hover:text-blue-700 transition-colors">
          Sign in
        </a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../client/inc/footer.php" ?>
