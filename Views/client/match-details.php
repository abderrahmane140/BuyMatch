<?php include_once __DIR__ . "/inc/header.php"?>

<!-- Improved styling with white and blue color scheme, clean layout -->
<div class="min-h-screen bg-neutral-100">
  <!-- Hero Section -->
  <div class="bg-blue-600 text-white py-8 px-4 shadow-sm">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-4xl font-bold text-balance"><?= htmlspecialchars($match['title']) ?></h1>
    </div>
  </div>

  <!-- Main Content -->
  <div class="max-w-4xl mx-auto px-4 py-12">
    
    <!-- Teams Section -->
    <div class="bg-blue-50 rounded-lg p-8 mb-12">
      <div class="flex items-center justify-center gap-8">
        <!-- Team 1 -->
        <div class="flex flex-col items-center">
          <img src="/BuyMatch/Uploads/<?= $match['team1_logo'] ?>" alt="<?= $match['team1_name'] ?>" class="w-24 h-24 object-cover rounded-lg mb-3 shadow-sm">
          <p class="text-lg font-semibold text-gray-800"><?= $match['team1_name'] ?></p>
        </div>

        <!-- VS Divider -->
        <div class="text-3xl font-bold text-blue-600">VS</div>

        <!-- Team 2 -->
        <div class="flex flex-col items-center">
          <img src="/BuyMatch/Uploads/<?= $match['team2_logo'] ?>" alt="<?= $match['team2_name'] ?>" class="w-24 h-24 object-cover rounded-lg mb-3 shadow-sm">
          <p class="text-lg font-semibold text-gray-800"><?= $match['team2_name'] ?></p>
        </div>
      </div>
    </div>

    <!-- Event Info Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
      <!-- Location Card -->
      <div class="bg-white border-2 border-blue-200 rounded-lg p-6">
        <p class="text-sm text-gray-600 mb-2">Location</p>
        <p class="text-xl font-semibold text-gray-900"><?= $match['location'] ?></p>
      </div>

      <!-- Duration Card -->
      <div class="bg-white border-2 border-blue-200 rounded-lg p-6">
        <p class="text-sm text-gray-600 mb-2">Duration</p>
        <p class="text-xl font-semibold text-gray-900"><?= $match['duration'] ?> min</p>
      </div>

      <!-- Seats Card -->
      <div class="bg-white border-2 border-blue-200 rounded-lg p-6">
        <p class="text-sm text-gray-600 mb-2">Available Seats</p>
        <p class="text-xl font-semibold text-gray-900"><?= $match['total_seats'] ?></p>
      </div>
    </div>

    <!-- Categories Section -->
    <div class="mb-8">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">Ticket Categories</h2>
      <ul class="space-y-3">
        <?php foreach ($categories as $cat): ?>
          <li class="bg-white  rounded-lg p-5 flex items-center justify-between hover:bg-blue-50 transition-colors">
            <span class="font-semibold text-gray-900"><?= htmlspecialchars($cat['name']) ?></span>
            <span class="text-2xl font-bold text-blue-600">$<?= number_format($cat['price'], 2) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- CTA Button -->
    <div class="bg-blue-600 rounded-lg p-8 text-center">
      <p class="text-white text-lg mb-4">Ready to get your tickets?</p>
      <button class="bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition-colors">
        Buy Tickets Now
      </button>
    </div>
  </div>
</div>

<?php include_once __DIR__ . "/inc/footer.php"?>
