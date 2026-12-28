<?php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$stats = $pdo->query("SELECT
    (SELECT COUNT(*) FROM products) as products,
    (SELECT COUNT(*) FROM news WHERE is_published = 1) as news,
    (SELECT COUNT(*) FROM gallery WHERE type = 'photo') as photos,
    (SELECT COUNT(*) FROM contacts WHERE is_read = 0) as unread,
    (SELECT COUNT(*) FROM leadership) as leadership
")->fetch();

$recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentNews = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 5")->fetchAll();
$currentPage = 'index';
include __DIR__ . '/includes/sidebar.php';
?>

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
    <?php
    $statCards = [
        ['label' => 'Total Products', 'value' => $stats['products'], 'icon' => '<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600'],
        ['label' => 'Total News', 'value' => $stats['news'], 'icon' => '<path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/><circle cx="7" cy="10" r="1.5"/>', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600'],
        ['label' => 'Photos', 'value' => $stats['photos'], 'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
        ['label' => 'Unread Inquiries', 'value' => $stats['unread'], 'icon' => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>', 'bg' => $stats['unread'] > 0 ? 'bg-red-50' : 'bg-gray-50', 'text' => $stats['unread'] > 0 ? 'text-red-600' : 'text-gray-600', 'alert' => $stats['unread'] > 0],
        ['label' => 'Leadership', 'value' => $stats['leadership'], 'icon' => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>', 'bg' => 'bg-purple-50', 'text' => 'text-purple-600'],
    ];
    foreach ($statCards as $sc): ?>
    <div class="<?= $sc['alert'] ? 'ring-1 ring-red-200' : '' ?> bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-50 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center gap-3">
            <div class="<?= $sc['bg'] ?> w-10 h-10 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 <?= $sc['text'] ?>" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><?= $sc['icon'] ?></svg>
            </div>
            <div>
                <p class="text-[11px] font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider"><?= $sc['label'] ?></p>
                <p class="text-xl font-bold text-gray-900 dark:text-white"><?= $sc['value'] ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Quick Actions -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-50 dark:border-gray-700 mb-6">
    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="products.php?action=add" class="flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white font-medium text-sm py-3 px-4 rounded-lg transition-colors">+ Add Product</a>
        <a href="news.php" class="flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white font-medium text-sm py-3 px-4 rounded-lg transition-colors">+ Add News</a>
        <a href="gallery.php" class="flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white font-medium text-sm py-3 px-4 rounded-lg transition-colors">+ Upload Photo</a>
        <a href="leadership.php" class="flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white font-medium text-sm py-3 px-4 rounded-lg transition-colors">+ Add Team Member</a>
    </div>
</div>

<!-- Recent Inquiries -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 mb-6">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Recent Inquiries</h3>
        <a href="contacts.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary hover:text-white font-medium px-3 py-1.5 rounded-lg transition">View All</a>
    </div>
    <?php if (empty($recentContacts)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-8">No inquiries yet.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3">Name</th><th class="px-5 py-3 hidden sm:table-cell">Email</th><th class="px-5 py-3 hidden md:table-cell">Subject</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($recentContacts as $c): ?>
                    <tr class="<?= !$c['is_read'] ? 'bg-red-50/30 dark:bg-red-900/10' : 'hover:bg-gray-50/50 dark:hover:bg-gray-700/50' ?> transition-colors">
                        <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($c['name']) ?></td>
                        <td class="px-5 py-3 hidden sm:table-cell dark:text-gray-400"><?= sanitize($c['email']) ?></td>
                        <td class="px-5 py-3 hidden md:table-cell dark:text-gray-400"><?= sanitize($c['subject'] ?? 'N/A') ?></td>
                        <td class="px-5 py-3 text-xs text-gray-400 dark:text-gray-500"><?= formatDate($c['created_at']) ?></td>
                        <td class="px-5 py-3">
                            <?php if ($c['is_read']): ?>
                                <span class="inline-flex bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Read</span>
                            <?php else: ?>
                                <span class="inline-flex bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Unread</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Recent News -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 mb-6">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Recent News</h3>
        <a href="news.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary hover:text-white font-medium px-3 py-1.5 rounded-lg transition">View All</a>
    </div>
    <?php if (empty($recentNews)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-8">No news articles.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3">Title</th><th class="px-5 py-3 hidden sm:table-cell">Author</th><th class="px-5 py-3 hidden md:table-cell">Date</th><th class="px-5 py-3">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($recentNews as $n): ?>
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($n['title']) ?></td>
                        <td class="px-5 py-3 hidden sm:table-cell text-gray-500 dark:text-gray-400"><?= sanitize($n['author']) ?></td>
                        <td class="px-5 py-3 hidden md:table-cell text-xs text-gray-400 dark:text-gray-500"><?= formatDate($n['created_at']) ?></td>
                        <td class="px-5 py-3">
                            <?php if ($n['is_published']): ?>
                                <span class="inline-flex bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Published</span>
                            <?php else: ?>
                                <span class="inline-flex bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Draft</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Recent Login Activity -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 mb-6">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Recent Login Activity</h3>
    </div>
    <?php
    $loginLogs = $pdo->query("SELECT * FROM admin_login_logs ORDER BY login_time DESC LIMIT 10")->fetchAll();
    $currentIP = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    ?>
    <?php if (empty($loginLogs)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-8">No login records yet.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3 dark:text-gray-400">Username</th><th class="px-5 py-3 dark:text-gray-400">IP Address</th><th class="px-5 py-3 hidden md:table-cell dark:text-gray-400">Browser</th><th class="px-5 py-3 hidden lg:table-cell dark:text-gray-400">Device</th><th class="px-5 py-3 dark:text-gray-400">Date & Time</th><th class="px-5 py-3 dark:text-gray-400">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($loginLogs as $lg): ?>
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($lg['username']) ?></td>
                        <td class="px-5 py-3 dark:text-gray-400 font-mono text-xs"><?= sanitize($lg['ip_address']) ?></td>
                        <td class="px-5 py-3 hidden md:table-cell dark:text-gray-400 text-xs"><?= sanitize($lg['browser']) ?></td>
                        <td class="px-5 py-3 hidden lg:table-cell dark:text-gray-400 text-xs"><?= sanitize($lg['device']) ?></td>
                        <td class="px-5 py-3 text-xs text-gray-400 dark:text-gray-500"><?= date('M j, Y h:i A', strtotime($lg['login_time'])) ?></td>
                        <td class="px-5 py-3">
                            <?php if ($lg['ip_address'] !== $currentIP): ?>
                                <span class="inline-flex bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Different IP</span>
                            <?php else: ?>
                                <span class="inline-flex bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Normal</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
