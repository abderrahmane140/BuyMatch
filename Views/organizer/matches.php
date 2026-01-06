<?php include_once __DIR__ . "/inc/header.php"?>

  <section class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50" id="modal">
      <div class="w-full sm:max-w-md modal-card bg-white rounded-2xl p-6 shadow-2xl mx-4">
          <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-semibold text-green-600" id="modal-title">Create Match</h3>
              <button id="closeBtn" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
          </div>
  
          <form action="/BuyMatch/organizer/Create" class="space-y-3" id="availability-form" method="POST">
              <input type="hidden" name="match_id" id="match_id" value="0">
              <label for="title">Title</label>
              <input class="w-full rounded border px-3 py-2" type="text" name="title" id="title" required />
        
              <label for="location">location</label>
              <input class="w-full rounded border px-3 py-2" type="text" name="location" id="location" required />

              <label for="match_date">match_date</label>
              <input class="w-full rounded border px-3 py-2" type="date" name="match_date" id="match_date" required />

              <button type="submit" class="w-full bg-blue-500 text-white rounded px-3 py-2">Save</button>
          </form>
      </div>
  </section>

<div class="p-8 bg-gray-100 min-h-screen">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">matchses</h1>
    <button 
    id="openBtn"
    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition"
    > 
     + Add New matchs
    </button>
  </div>

  <div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">matchs Date</th>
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
            <form action="/BuyMatch/organizer/delete" method="POST" class="mt-2">
              <input type="hidden" name="matchId" value="<?= $match['id'] ?>?>">
              <button type="submit"><i class="fa-solid fa-trash text-red-600"></i></button>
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
  const closeBtn = document.getElementById('closeBtn');
  const openBtn = document.getElementById('openBtn');

  const form = document.getElementById('availability-form');
  const match_id = document.getElementById('match_id');
  const title = document.getElementById('title');
  const location = document.getElementById('location');
  const match_date = document.getElementById('match_date');
  const modal_title = document.getElementById('modal-title');

  openBtn.addEventListener('click', () => {
    form.action = "/BuyMatch/organizer/create";
    form.reset();
    match_id.value = 0;
    modal_title.textContent = "Create Match";

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  });

  closeBtn.addEventListener('click', () => {
    modal.classList.remove('flex');
    modal.classList.add('hidden');
  });

  window.openModal = function (data) {
    form.action = "/BuyMatch/organizer/update";
    match_id.value = data.id;
    title.value = data.title;
    location.value = data.location;
    match_date.value = data.match_date.split(' ')[0];
    modal_title.textContent = "Update Match";

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  };

});
</script>


<?php include_once __DIR__ . "/inc/footer.php"?>
