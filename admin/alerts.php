<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mail-helper.php';
if (!isAdmin()) redirect('login.php');

// Mark single as read
if (isset($_POST['mark_read']) && isset($_POST['file'])) {
    markAlertRead(basename($_POST['file']));
}
// Mark all as read
if (isset($_POST['mark_all'])) {
    markAllAlertsRead();
}
// View single alert
if (isset($_GET['view'])) {
    $viewFile = basename($_GET['view']);
    $jsonFile = ALERTS_DIR . pathinfo($viewFile, PATHINFO_FILENAME) . '.json';
    markAlertRead(pathinfo($viewFile, PATHINFO_FILENAME));
    $alertContent = file_get_contents(ALERTS_DIR . $viewFile);
    $currentPage = 'alerts';
    include __DIR__ . '/includes/sidebar.php';
    ?>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold dark:text-white">Alert Details</h3>
            <a href="alerts.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 font-medium px-3 py-1.5 rounded-lg transition">&larr; Back to All</a>
        </div>
        <iframe srcdoc="<?php echo htmlspecialchars($alertContent); ?>" class="w-full h-[600px] border border-gray-200 dark:border-gray-700 rounded-lg" style="background:#f3f4f6;"></iframe>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$alerts = getAlertsList(50);
$unreadCount = getUnreadAlerts();
$currentPage = 'alerts';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (isset($_GET['cleared'])): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span>All alerts marked as read.</span>
    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <div>
            <h3 class="text-base font-bold dark:text-white">Security Email Alerts (<?= count($alerts) ?>)</h3>
            <?php if ($unreadCount > 0): ?>
                <p class="text-xs text-amber-600 dark:text-amber-400 mt-1"><?= $unreadCount ?> unread alert(s)</p>
            <?php endif; ?>
        </div>
        <form method="POST">
            <button name="mark_all" value="1" class="text-xs bg-primary/10 text-primary dark:bg-primary/20 dark:text-accent hover:bg-primary hover:text-white font-medium px-3 py-1.5 rounded-lg transition">Mark All Read</button>
        </form>
    </div>

    <?php if (empty($alerts)): ?>
        <div class="text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-200 dark:text-gray-700 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h4 class="text-lg font-semibold text-gray-400 dark:text-gray-600 mb-1">No Alerts Yet</h4>
            <p class="text-sm text-gray-300 dark:text-gray-700">Login and password change alerts will appear here.</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-50 dark:divide-gray-700">
            <?php foreach ($alerts as $a): ?>
            <div class="px-5 py-4 flex items-center justify-between <?= !$a['read'] ? 'bg-amber-50/50 dark:bg-amber-900/10' : 'hover:bg-gray-50/30 dark:hover:bg-gray-700/30' ?> transition-colors">
                <div class="flex items-center gap-3">
                    <?php if (!$a['read']): ?>
                        <span class="w-2 h-2 bg-amber-500 rounded-full shrink-0"></span>
                    <?php else: ?>
                        <span class="w-2 h-2 bg-gray-300 dark:bg-gray-600 rounded-full shrink-0"></span>
                    <?php endif; ?>
                    <div>
                        <p class="text-sm font-medium dark:text-gray-200">
                            <?php if ($a['type'] === 'login'): ?>
                                <span class="text-amber-600 dark:text-amber-400">Login Alert</span>
                            <?php elseif (str_contains($a['type'], 'password')): ?>
                                <span class="text-blue-600 dark:text-blue-400">Password Changed</span>
                            <?php else: ?>
                                <span class="text-gray-500 dark:text-gray-400"><?= htmlspecialchars($a['type']) ?></span>
                            <?php endif; ?>
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500"><?= date('M j, Y h:i A', strtotime($a['time'])) ?> — Sent to: <?= ALERT_EMAIL_TO ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="?view=<?= htmlspecialchars($a['html_file']) ?>" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary hover:text-white font-medium px-3 py-1.5 rounded-lg transition">View</a>
                    <form method="POST">
                        <input type="hidden" name="file" value="<?= htmlspecialchars($a['html_file']) ?>">
                        <button name="mark_read" value="1" class="text-xs <?= $a['read'] ? 'text-gray-300 dark:text-gray-600' : 'text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/20' ?> font-medium px-2 py-1 rounded-md transition">Mark Read</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
