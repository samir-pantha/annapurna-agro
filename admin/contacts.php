<?php
require_once __DIR__ . '/../includes/functions.php';

/* ---- AJAX: Mark as read ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_read') {
    header('Content-Type: application/json');
    if (isset($_POST['id'])) {
        $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?")->execute([(int)$_POST['id']]);
        echo json_encode(['success' => true]);
    }
    exit;
}

/* ---- Delete contact ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([(int)$_POST['delete_id']]);
    $message = 'Contact inquiry deleted.';
}

/* ---- Export CSV ---- */
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="inquiries_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['#', 'Name', 'Phone', 'Email', 'Subject', 'Message', 'Date', 'Status']);
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
    foreach ($stmt as $row) {
        fputcsv($out, [
            $row['id'], $row['name'], $row['phone'], $row['email'],
            $row['subject'], $row['message'], $row['created_at'],
            $row['is_read'] ? 'Read' : 'Unread'
        ]);
    }
    fclose($out);
    exit;
}

/* ---- Fetch inquiries ---- */
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM contacts";
if ($filter === 'unread') $sql .= " WHERE is_read = 0";
elseif ($filter === 'read') $sql .= " WHERE is_read = 1";
$sql .= " ORDER BY created_at DESC";
$contacts = $pdo->query($sql)->fetchAll();

$currentPage = 'contacts';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (!empty($message)): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 dark:text-emerald-500 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700"
     x-data="{ showModal: false, modalData: null }">

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Contact Inquiries</h3>
        <a href="?export=csv" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">Export CSV</a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-1 px-5 py-3 border-b border-gray-50 dark:border-gray-700">
        <a href="?filter=all" class="text-xs font-medium px-3 py-1.5 rounded-lg transition <?= $filter === 'all' ? 'bg-primary text-white' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' ?>">All</a>
        <a href="?filter=unread" class="text-xs font-medium px-3 py-1.5 rounded-lg transition <?= $filter === 'unread' ? 'bg-primary text-white' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' ?>">Unread</a>
        <a href="?filter=read" class="text-xs font-medium px-3 py-1.5 rounded-lg transition <?= $filter === 'read' ? 'bg-primary text-white' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' ?>">Read</a>
    </div>

    <?php if (empty($contacts)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No inquiries found.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3">Name</th><th class="px-5 py-3 hidden sm:table-cell">Phone</th><th class="px-5 py-3 hidden md:table-cell">Email</th><th class="px-5 py-3 hidden lg:table-cell">Subject</th><th class="px-5 py-3 hidden lg:table-cell">Date</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($contacts as $c): ?>
                    <tr class="<?= !$c['is_read'] ? 'bg-red-50/30 dark:bg-red-900/10' : 'hover:bg-gray-50/50 dark:hover:bg-gray-700/50' ?> transition-colors">
                        <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($c['name']) ?></td>
                        <td class="px-5 py-3 hidden sm:table-cell dark:text-gray-400"><?= sanitize($c['phone']) ?></td>
                        <td class="px-5 py-3 hidden md:table-cell"><a href="mailto:<?= sanitize($c['email']) ?>" class="text-primary dark:text-accent hover:underline"><?= sanitize($c['email']) ?></a></td>
                        <td class="px-5 py-3 hidden lg:table-cell dark:text-gray-400"><?= sanitize($c['subject'] ?? '&mdash;') ?></td>
                        <td class="px-5 py-3 hidden lg:table-cell text-xs text-gray-400 dark:text-gray-500"><?= formatDate($c['created_at']) ?></td>
                        <td class="px-5 py-3">
                            <?php if ($c['is_read']): ?>
                                <span class="inline-flex bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Read</span>
                            <?php else: ?>
                                <span class="inline-flex bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Unread</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <button type="button" @click="(async () => {
                                    showModal = true;
                                    modalData = <?= json_encode([
                                        'name' => $c['name'],
                                        'phone' => $c['phone'],
                                        'email' => $c['email'],
                                        'subject' => $c['subject'] ?? '',
                                        'message' => $c['message'],
                                        'is_read' => $c['is_read'],
                                        'id' => $c['id'],
                                        'created_at' => $c['created_at'],
                                    ]) ?>;
                                    if (!modalData.is_read || modalData.is_read == '0') {
                                        try {
                                            fetch('', { method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded'}, body: 'action=mark_read&id=' + modalData.id });
                                            setTimeout(() => window.location.reload(), 500);
                                        } catch(e) {}
                                    }
                                })()" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white font-medium px-3 py-1 rounded-md transition">View</button>
                                <form method="POST" onsubmit="return confirm('Delete this inquiry?');">
                                    <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="text-xs text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium px-3 py-1 rounded-md transition">Del</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Message Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-[100]">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/40" @click="showModal = false"></div>
        <!-- Panel -->
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base dark:text-white">Message Details</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 text-xl leading-none">&times;</button>
            </div>
            <template x-if="modalData">
                <div class="space-y-2 text-sm">
                    <div class="grid grid-cols-3 gap-1"><span class="text-gray-400 dark:text-gray-500 font-medium">Name:</span><span class="col-span-2 dark:text-gray-200" x-text="modalData.name"></span></div>
                    <div class="grid grid-cols-3 gap-1"><span class="text-gray-400 dark:text-gray-500 font-medium">Phone:</span><span class="col-span-2 dark:text-gray-200" x-text="modalData.phone"></span></div>
                    <div class="grid grid-cols-3 gap-1"><span class="text-gray-400 dark:text-gray-500 font-medium">Email:</span><span class="col-span-2"><a :href="'mailto:' + modalData.email" class="text-primary dark:text-accent hover:underline" x-text="modalData.email"></a></span></div>
                    <div class="grid grid-cols-3 gap-1"><span class="text-gray-400 dark:text-gray-500 font-medium">Subject:</span><span class="col-span-2 dark:text-gray-200" x-text="modalData.subject || '—'"></span></div>
                    <div class="grid grid-cols-3 gap-1"><span class="text-gray-400 dark:text-gray-500 font-medium">Date:</span><span class="col-span-2 text-gray-400 dark:text-gray-500" x-text="modalData.created_at"></span></div>
                    <div class="pt-3 mt-3 border-t border-gray-100 dark:border-gray-700">
                        <p class="text-gray-400 dark:text-gray-500 mb-1.5">Message:</p>
                        <p class="text-gray-500 dark:text-gray-400 leading-relaxed italic" x-text="modalData.message"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
