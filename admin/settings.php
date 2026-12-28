<?php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keys = ['company_name','tagline','phone_1','phone_2','email','address','address_short',
             'whatsapp','office_hours','map_lat','map_lng','map_embed_url',
             'map_directions_url','map_view_url','facebook_url','instagram_url','youtube_url'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            updateSetting($key, sanitize($_POST[$key]));
        }
    }
    $saved = true;
}
$s = getAllSettings();

// Refresh $s after save
$s = getAllSettings();

$currentPage = 'settings';
include __DIR__ . '/includes/sidebar.php';

// Timestamp
$lastUpdated = $pdo->query("SELECT MAX(updated_at) FROM site_settings")->fetchColumn();
?>

<?php if ($saved): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-5 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span>All settings saved successfully!</span>
    <button @click="show = false" class="text-emerald-400 dark:text-emerald-500 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<form method="POST" class="space-y-6">

    <!-- GROUP 1 — General -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-5">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
            <h3 class="text-base font-bold dark:text-white">General Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Company Name</label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($s['company_name'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tagline</label>
                <input type="text" name="tagline" value="<?= htmlspecialchars($s['tagline'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
    </div>

    <!-- GROUP 2 — Contact Information -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-5">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <h3 class="text-base font-bold dark:text-white">Contact Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone Number 1</label>
                <input type="text" name="phone_1" value="<?= htmlspecialchars($s['phone_1'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone Number 2</label>
                <input type="text" name="phone_2" value="<?= htmlspecialchars($s['phone_2'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Address</label>
                <input type="text" name="email" value="<?= htmlspecialchars($s['email'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">WhatsApp Number</label>
                <input type="text" name="whatsapp" value="<?= htmlspecialchars($s['whatsapp'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Numbers only, no + or dashes. Example: 977715438002</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Full Address</label>
                <input type="text" name="address" value="<?= htmlspecialchars($s['address'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Short Address</label>
                <input type="text" name="address_short" value="<?= htmlspecialchars($s['address_short'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Office Hours</label>
                <input type="text" name="office_hours" value="<?= htmlspecialchars($s['office_hours'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
    </div>

    <!-- GROUP 3 — Map Settings -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <h3 class="text-base font-bold dark:text-white">Map Settings</h3>
            </div>
            <a href="<?= htmlspecialchars($s['map_view_url'] ?? '#') ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary hover:text-white font-medium px-3 py-1.5 rounded-lg transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v7a2 2 0 002 2h11a2 2 0 002-2v-4m-9 4l4 4m0-4l-4 4"/><rect x="8" y="11" width="8" height="6" rx="1"/></svg>
                Preview Map
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Map Latitude</label>
                <input type="text" name="map_lat" value="<?= htmlspecialchars($s['map_lat'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Map Longitude</label>
                <input type="text" name="map_lng" value="<?= htmlspecialchars($s['map_lng'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Google Maps Embed URL</label>
                <textarea name="map_embed_url" rows="3" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($s['map_embed_url'] ?? '') ?></textarea>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">To get embed URL: Google Maps → Share → Embed a map → copy src value</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">View Location URL</label>
                <input type="text" name="map_view_url" value="<?= htmlspecialchars($s['map_view_url'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Get Directions URL</label>
                <input type="text" name="map_directions_url" value="<?= htmlspecialchars($s['map_directions_url'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
    </div>

    <!-- GROUP 4 — Social Media -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-5">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/><path d="M10.172 13.828a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            <h3 class="text-base font-bold dark:text-white">Social Media</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Facebook URL</label>
                <input type="text" name="facebook_url" value="<?= htmlspecialchars($s['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/..." class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Instagram URL</label>
                <input type="text" name="instagram_url" value="<?= htmlspecialchars($s['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/..." class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">YouTube URL</label>
                <input type="text" name="youtube_url" value="<?= htmlspecialchars($s['youtube_url'] ?? '') ?>" placeholder="https://youtube.com/..." class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
    </div>

    <!-- Sticky Save Bar -->
    <div class="sticky bottom-0 bg-white dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700 px-6 py-4 flex items-center justify-between rounded-t-xl shadow-[0_-2px_10px_rgba(0,0,0,0.05)] -mx-1">
        <div class="text-xs text-gray-400 dark:text-gray-500">
            <?php if ($lastUpdated): ?>
                Last updated: <?= date('M j, Y g:i A', strtotime($lastUpdated)) ?>
            <?php else: ?>
                Settings have not been saved yet
            <?php endif; ?>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-semibold px-8 py-3 rounded-xl transition-colors text-sm shadow-lg shadow-primary/20">
            Save All Settings
        </button>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
