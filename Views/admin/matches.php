<?php include_once __DIR__ . "/inc/header.php"?>

<div class="overflow-x-auto bg-white shadow-md rounded-lg">
    <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Title</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Location</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Match Date</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Organizer ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Action</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            <?php foreach ($matches as $match): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?= htmlspecialchars($match['id']) ?>
                    </td>

                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <?= htmlspecialchars($match['title']) ?>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?= htmlspecialchars($match['location']) ?>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?= date('Y-m-d H:i', strtotime($match['match_date'])) ?>
                    </td>

                    <td class="px-6 py-4 text-sm">
                        <?php
                            $statusColors = [
                                'pending'  => 'bg-yellow-100 text-yellow-700',
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                            ];
                            $color = $statusColors[$match['status']] ?? 'bg-gray-100 text-gray-700';
                        ?>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $color ?>">
                            <?= ucfirst($match['status']) ?>
                        </span>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?= htmlspecialchars($match['organizer_id']) ?>
                    </td>

                    <td class="flex justify-around item-center mt-3">
                        <form action="/BuyMatch/admin/matches/update" method="POST">
                            <input type="hidden" name="match_id" value="<?= $match['id'] ?>">
                            <input type="hidden" name="status" value="approved">
                            <button class="text-green-400 hover:text-green-600" type="submit">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>

                        <form action="/BuyMatch/admin/matches/update" method="POST">
                            <input type="hidden" name="match_id" value="<?= $match['id'] ?>">
                            <input type="hidden" name="status" value="rejected">
                            <button class="text-red-400 hover:text-red-600" type="submit">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<?php include_once __DIR__ . "/inc/footer.php"?>
