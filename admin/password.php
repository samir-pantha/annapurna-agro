<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mail-helper.php';
redirectIfNotAdmin();

$message = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    if (!$admin) { header("Location: login.php"); exit; }

    if (!password_verify($current, $admin['password_hash'])) {
        $errorMsg = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $errorMsg = 'New password must be at least 6 characters.';
    } elseif ($new !== $confirm) {
        $errorMsg = 'New passwords do not match.';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE admins SET password_hash = ? WHERE id = ?")->execute([$hash, $admin['id']]);

        // Send password change notification
        $to = 'nuradevpantha@gmail.com';
        date_default_timezone_set('Asia/Kathmandu');
        $time = date('D, d M Y h:i:s A T');
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

        // Send email alert
        $sent = sendPasswordChangeAlert($admin['username']);

        $message = 'Password changed successfully!';
    }
}
$currentPage = 'password';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if ($message): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>
<?php if ($errorMsg): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-sm font-medium px-4 py-3 rounded-xl border border-red-100 dark:border-red-800 flex items-center justify-between">
    <span><?= htmlspecialchars($errorMsg) ?></span>
    <button @click="show = false" class="text-red-400 hover:text-red-600">&times;</button>
</div>
<?php endif; ?>

<div class="max-w-lg">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <h3 class="text-lg font-bold dark:text-white mb-6">Change Password</h3>
        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Current Password</label>
                <input type="password" name="current_password" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">New Password</label>
                <input type="password" name="new_password" required minlength="6" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Confirm New Password</label>
                <input type="password" name="confirm_password" required minlength="6" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
            </div>
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">Change Password</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
