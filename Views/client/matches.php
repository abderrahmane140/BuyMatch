  <?php include_once __DIR__ . "/inc/header.php"?>

  <div class="p-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto">
      <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Upcoming Matches</h1>
        <p class="text-gray-600">Browse and book tickets for upcoming football matches</p>
      </div>

      <!-- Matches Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($matchs as $match) { ?>
          <a href="/BuyMatch/matches/<?= $match['id'] ?>">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
              
              <!-- Card Header -->
              <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-5 text-white">
                <h3 class="text-xl font-bold mb-1"><?= htmlspecialchars($match['title']) ?></h3>
                <div class="flex items-center text-blue-100 text-sm">
                  <i class="fa-solid fa-location-dot mr-2"></i>
                  <span><?= htmlspecialchars($match['location']) ?></span>
                </div>
              </div>
    
              <!-- Teams Section -->
              <div class="p-6 bg-gradient-to-br from-blue-50 to-white">
                <div class="flex items-center justify-between">
                  <!-- Team 1 -->
                  <div class="flex flex-col items-center flex-1">
                    <?php if (!empty($match['team1_logo'])) : ?>
                      <img src="/BuyMatch/Uploads/<?= htmlspecialchars($match['team1_logo']) ?>" 
                          alt="<?= htmlspecialchars($match['team1_name']) ?>" 
                          class="w-20 h-20 object-contain mb-3">
                    <?php else : ?>
                      <div class="w-20 h-20 bg-blue-200 rounded-full flex items-center justify-center mb-3">
                        <i class="fa-solid fa-shield text-blue-600 text-3xl"></i>
                      </div>
                    <?php endif; ?>
                    <p class="font-bold text-gray-800 text-center">
                      <?= htmlspecialchars($match['team1_name']) ?>
                    </p>
                  </div>
    
                  <!-- VS Badge -->
                  <div class="px-4">
                    <div class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg shadow-md">
                      VS
                    </div>
                  </div>
    
                  <!-- Team 2 -->
                  <div class="flex flex-col items-center flex-1">
                    <?php if (!empty($match['team2_logo'])) : ?>
                      <img src="/BuyMatch/Uploads/<?= htmlspecialchars($match['team2_logo']) ?>" 
                          alt="<?= htmlspecialchars($match['team2_name']) ?>" 
                          class="w-20 h-20 object-contain mb-3">
                    <?php else : ?>
                      <div class="w-20 h-20 bg-blue-200 rounded-full flex items-center justify-center mb-3">
                        <i class="fa-solid fa-shield text-blue-600 text-3xl"></i>
                      </div>
                    <?php endif; ?>
                    <p class="font-bold text-gray-800 text-center">
                      <?= htmlspecialchars($match['team2_name']) ?>
                    </p>
                  </div>
                </div>
              </div>
    
              <!-- Match Details -->
              <div class="px-6 pb-4 space-y-3">
                <div class="flex items-center text-gray-700">
                  <i class="fa-solid fa-calendar text-blue-600 w-6"></i>
                  <span class="ml-3 font-medium"><?= date('l, M d, Y', strtotime($match['match_date'])) ?></span>
                </div>
                
                <div class="flex items-center text-gray-700">
                  <i class="fa-solid fa-clock text-blue-600 w-6"></i>
                  <span class="ml-3"><?= date('H:i', strtotime($match['match_date'])) ?> - <?= $match['duration'] ?> min</span>
                </div>
                
                <div class="flex items-center text-gray-700">
                  <i class="fa-solid fa-chair text-blue-600 w-6"></i>
                  <span class="ml-3"><?= $match['total_seats'] ?> seats available</span>
                </div>
              </div>
    
              <!-- Ticket Categories -->
              <?php if (!empty($match['category_names']) && !empty($match['category_prices'])) : 
                $names = explode('|', $match['category_names']);
                $prices = explode('|', $match['category_prices']);
              ?>
                <div class="px-6 pb-4">
                  <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4">
                    <p class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Ticket Categories</p>
                    <div class="space-y-2">
                      <?php foreach($names as $idx => $catName) : ?>
                        <div class="flex justify-between items-center bg-white rounded-lg px-4 py-2 shadow-sm">
                          <span class="font-semibold text-gray-800"><?= htmlspecialchars($catName) ?></span>
                          <span class="text-blue-600 font-bold text-lg"><?= number_format($prices[$idx], 2) ?>DH</span>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </a>
        <?php } ?>
      </div>

      <!-- Empty State -->
      <?php if (empty($matchs)) : ?>
        <div class="text-center py-20">
          <div class="inline-block p-8 bg-white rounded-full shadow-lg mb-6">
            <i class="fa-solid fa-calendar-xmark text-blue-600 text-7xl"></i>
          </div>
          <h3 class="text-3xl font-bold text-gray-800 mb-3">No Matches Available</h3>
          <p class="text-gray-600 text-lg">Check back soon for upcoming matches!</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php include_once __DIR__ . "/inc/footer.php"?>