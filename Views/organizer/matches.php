<?php include_once __DIR__ . "/inc/header.php"?>

  <section class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50" id="modal">
    <div class="w-full sm:max-w-md bg-white rounded-2xl p-6 shadow-2xl mx-4">

      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-green-600" id="modal-title">Create Match</h3>
        <button id="closeBtn" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
      </div>

      <form
        id="availability-form"
        action="/BuyMatch/organizer/Create"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-3"
      >
        <input type="hidden" name="match_id" id="match_id">

        <div class="flex gap-2">
          <input id="title" class="w-full rounded border px-3 py-2" type="text" name="title" placeholder="Match title" required>
          <input id="location" class="w-full rounded border px-3 py-2" type="text" name="location" placeholder="Location" required>
        </div>
        <input id="match_date" class="w-full rounded border px-3 py-2" type="datetime-local" name="match_date" required>

        <hr>

        <!-- Team 1 -->
        <input id="team1_name" class="w-full rounded border px-3 py-2" type="text" name="team1_name" placeholder="Team 1 name" required>
        <input id="team1_logo" class="w-full rounded border px-3 py-2" type="file" name="team1_logo" accept="image/*">

        <!-- Team 2 -->
        <input id="team2_name" class="w-full rounded border px-3 py-2" type="text" name="team2_name" placeholder="Team 2 name" required>
        <input id="team2_logo" class="w-full rounded border px-3 py-2" type="file" name="team2_logo" accept="image/*">

        <input id="duration" class="w-full rounded border px-3 py-2" type="number" placeholder="duration Exemple 90" name="duration" >
        <input id="total_seats" placeholder="Total Seats" class="w-full rounded border px-3 py-2" type="number" name="total_seats" max="2000" required>
        <hr class="my-4">

        <!-- Categories -->
        <div>
          <h4 class="font-semibold text-gray-700 mb-2">Ticket Categories</h4>
          <div class="grid grid-cols-3 gap-3">
            <input class="rounded border px-3 py-2" type="text" name="categories[0][name]" value="VIP" readonly>
            <input class="rounded border px-3 py-2" type="text" name="categories[1][name]" value="Regular" readonly>
            <input class="rounded border px-3 py-2" type="text" name="categories[2][name]" value="Economy" readonly>

            <input id="category_0_price" class="rounded border px-3 py-2" type="number" step="0.01" name="categories[0][price]" placeholder="Price">
            <input id="category_1_price" class="rounded border px-3 py-2" type="number" step="0.01" name="categories[1][price]" placeholder="Price">
            <input id="category_2_price" class="rounded border px-3 py-2" type="number" step="0.01" name="categories[2][price]" placeholder="Price">
          </div>
        </div>

        <button class="w-full bg-blue-500 text-white rounded px-3 py-2">
          Save Match
        </button>
      </form>

    </div>
  </section>


  <div class="p-8 bg-gray-100 min-h-screen">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Matches</h1>
      <button 
      id="openBtn"
      class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition"
      > 
      + Add New Match
      </button>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Match Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organizer ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach($matchs as $match) {?>
          <tr>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= $match['id'] ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($match['title']) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($match['location']) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= date('Y-m-d H:i', strtotime($match['match_date'])) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
              <?php if ($match['status'] === 'pending') : ?>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
              <?php elseif ($match['status'] === 'approved') : ?>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Approved</span>
              <?php else : ?>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>
              <?php endif; ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= $match['organizer_id'] ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2 flex">
            <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md shadow"
                type="button"
                onclick='openModal(<?= htmlspecialchars(json_encode($match), ENT_QUOTES, "UTF-8") ?>)'>
                <i class="fa-solid fa-pen-to-square"></i>
              </button>
              <form action="/BuyMatch/organizer/delete" method="POST" class="inline">
                <input type="hidden" name="matchId" value="<?= $match['id'] ?>">
                <button type="submit" onclick="return confirm('Are you sure you want to delete this match?')">
                  <i class="fa-solid fa-trash text-red-600"></i>
                </button>
              </form>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', () => {

  const modal = document.getElementById('modal');
  const openBtn = document.getElementById('openBtn');
  const closeBtn = document.getElementById('closeBtn');
  const form = document.getElementById('availability-form');

  const modalTitle = document.getElementById('modal-title');

  const match_id = document.getElementById('match_id');
  const title = document.getElementById('title');
  const location = document.getElementById('location');
  const match_date = document.getElementById('match_date');
  const team1_name = document.getElementById('team1_name');
  const team2_name = document.getElementById('team2_name');
  const duration = document.getElementById('duration');
  const total_seats = document.getElementById('total_seats');

  openBtn.addEventListener('click', () => {
    form.action = "/BuyMatch/organizer/create";
    form.reset();
    match_id.value = '';
    modalTitle.textContent = "Create Match";

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  });

  closeBtn.addEventListener('click', () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  });

  window.openModal = function (data) {
    form.action = "/BuyMatch/organizer/update";

    match_id.value = data.id;
    title.value = data.title;
    location.value = data.location;

    // datetime-local format: YYYY-MM-DDTHH:MM
    match_date.value = data.match_date.replace(' ', 'T').slice(0, 16);

    team1_name.value = data.team1_name ?? '';
    team2_name.value = data.team2_name ?? '';
    duration.value = data.duration ?? 90;
    total_seats.value = data.total_seats ?? '';

    // Populate categories
    if (data.category_names && data.category_prices) {
      const names = data.category_names.split('|');
      const prices = data.category_prices.split('|');
      
      // Map category names to their index positions
      const categoryMap = {
        'VIP': 0,
        'Regular': 1,
        'Economy': 2
      };
      
      // Clear all price inputs first
      for (let i = 0; i < 3; i++) {
        const priceInput = document.querySelector(`input[name="categories[${i}][price]"]`);
        if (priceInput) priceInput.value = '';
      }
      
      // Fill in the prices based on category names
      names.forEach((name, idx) => {
        const categoryIndex = categoryMap[name];
        if (categoryIndex !== undefined && prices[idx]) {
          const priceInput = document.querySelector(`input[name="categories[${categoryIndex}][price]"]`);
          if (priceInput) {
            priceInput.value = prices[idx];
          }
        }
      });
    }

    modalTitle.textContent = "Update Match";

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  };

});
</script>

  <?php include_once __DIR__ . "/inc/footer.php"?>