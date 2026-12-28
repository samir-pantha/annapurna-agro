<?php
require_once __DIR__ . '/../includes/functions.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $pdo->prepare("INSERT INTO technical_support (title, category, content) VALUES (?, ?, ?)")->execute([
            sanitize($_POST['title']), sanitize($_POST['category']), sanitize($_POST['content'])
        ]);
        $message = 'Article added.';
    } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $pdo->prepare("DELETE FROM technical_support WHERE id = ?")->execute([$_POST['id']]);
        $message = 'Article deleted.';
    }
}

$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM technical_support";
if ($filter !== 'all') $sql .= " WHERE category = ?";
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$filter !== 'all' ? $stmt->execute([$filter]) : $stmt->execute();
$articles = $stmt->fetchAll();

$currentPage = 'technical';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (!empty($message)): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 dark:text-emerald-500 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700" x-data="{ openModal: false }">

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Technical Support</h3>
        <button type="button" @click="openModal = true" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">Add Article</button>
    </div>

    <!-- Category Filter Tabs -->
    <div class="flex items-center gap-1 px-5 py-3 border-b border-gray-50 dark:border-gray-700 overflow-x-auto">
        <?php
        $catMap = [
            'all' => 'All',
            'khor_management' => 'Khor Management',
            'vaccination' => 'Vaccination',
            'brooding' => 'Brooding',
            'feed_medicine' => 'Feed & Medicine',
        ];
        foreach ($catMap as $key => $label): ?>
            <a href="?filter=<?= $key ?>" class="text-xs font-medium px-3 py-1.5 rounded-lg transition whitespace-nowrap <?= $filter === $key ? 'bg-primary text-white' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($articles)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No technical articles yet. Add your first article!</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3">Title</th><th class="px-5 py-3 hidden sm:table-cell">Category</th><th class="px-5 py-3 hidden md:table-cell">Date</th><th class="px-5 py-3">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($articles as $a): ?>
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-5 py-3 font-medium truncate max-w-xs dark:text-gray-200"><?= sanitize($a['title']) ?></td>
                        <td class="px-5 py-3 hidden sm:table-cell">
                            <?php
                                $badgeMap = [
                                    'khor_management' => 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400',
                                    'vaccination' => 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400',
                                    'brooding' => 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400',
                                    'feed_medicine' => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400',
                                ];
                            ?>
                            <span class="inline-flex <?= $badgeMap[$a['category']] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400' ?> text-[10px] font-bold px-2 py-0.5 rounded-full"><?= str_replace('_', ' ', ucwords($a['category'], '_')) ?></span>
                        </td>
                        <td class="px-5 py-3 hidden md:table-cell text-xs text-gray-400 dark:text-gray-500"><?= formatDate($a['created_at']) ?></td>
                        <td class="px-5 py-3">
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this article?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                <button type="submit" class="text-xs text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium px-3 py-1 rounded-md transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Add Article Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/40" @click="openModal = false"></div>
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base dark:text-white">Add Technical Article</h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="add">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title</label>
                    <input type="text" name="title" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Category</label>
                    <select name="category" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        <option value="khor_management">Khor Management</option>
                        <option value="vaccination">Vaccination</option>
                        <option value="brooding">Brooding</option>
                        <option value="feed_medicine">Feed & Medicine</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Content</label>
                    <textarea name="content" rows="8" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"></textarea>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-medium py-2.5 rounded-lg transition-colors">Save</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
