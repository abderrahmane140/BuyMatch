<?php include_once __DIR__ . "/inc/header.php"?>

<div class="p-6 bg-gray-100 min-h-screen">

  <h1 class="text-2xl font-bold mb-6 text-gray-800">Organizers</h1>

  <div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="min-w-full divide-y divide-gray-200">
      
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created At</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>

        </tr>
      </thead>

      <tbody class="divide-y divide-gray-200">
        <?php foreach ($organizers as $organizer): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm text-gray-700">
              <?= $organizer['id'] ?>
            </td>

            <td class="px-6 py-4 text-sm text-gray-700">
              <?= htmlspecialchars($organizer['name']) ?>
            </td>

            <td class="px-6 py-4 text-sm text-gray-700">
              <?= htmlspecialchars($organizer['email']) ?>
            </td>

            <td class="px-6 py-4 text-sm text-gray-700">
              <?= htmlspecialchars($organizer['phone']) ?>
            </td>

            <td class="px-6 py-4 text-sm">
              <?php if ($organizer['is_active']): ?>
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                  Active
                </span>
              <?php else: ?>
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                  Inactive
                </span>
              <?php endif; ?>
            </td>

            <td class="px-6 py-4 text-sm text-gray-600">
              <?= date('Y-m-d', strtotime($organizer['created_at'])) ?>
            </td>

            <td class="px-6 py-4 text-sm text-gray-600">
                <form action="/BuyMatch/admin/organizers/update" method="POST">
                    <input type="hidden" name="organizer_id" value="<?= $organizer['id'] ?>">
                    <button type="submit"><i class="fa-regular fa-circle-dot"></i></button>
                </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>

    </table>
  </div>
</div>

<?php include_once __DIR__ . "/inc/footer.php"?>
