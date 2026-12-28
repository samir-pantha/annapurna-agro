<?php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$message = '';

// Create about_section table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS about_section (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    subtitle VARCHAR(255),
    about_content TEXT,
    image VARCHAR(255),
    image2 VARCHAR(255),
    mission TEXT,
    vision TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// Check if record exists, create default if not
$check = $pdo->query("SELECT COUNT(*) FROM about_section")->fetchColumn();
if ($check === '0') {
    $pdo->exec("INSERT INTO about_section (title, subtitle, about_content, mission, vision) VALUES (
        'About Annapurna Agro Industries',
        'Nepal\'s Trusted Feed Manufacturer',
        'Established in 2007, Annapurna Agro Industries Pvt. Ltd. has been a leading manufacturer of high-quality animal feed in Rupandehi, Nepal. We produce premium broiler, layer, cattle, and pig feed using advanced technology and quality ingredients. Our products meet international standards and have earned the trust of thousands of farmers across Nepal.',
        'To provide high-quality, affordable animal feed to Nepali farmers and contribute to the growth of Nepal\'s agricultural sector.',
        'To become the most trusted and innovative feed company in South Asia.'
    )");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $aboutContent = sanitize($_POST['about_content']);
    $mission = sanitize($_POST['mission']);
    $vision = sanitize($_POST['vision']);

    $updates = [];
    $params = [];
    $updates[] = 'title = ?'; $params[] = $title;
    $updates[] = 'subtitle = ?'; $params[] = $subtitle;
    $updates[] = 'about_content = ?'; $params[] = $aboutContent;
    $updates[] = 'mission = ?'; $params[] = $mission;
    $updates[] = 'vision = ?'; $params[] = $vision;

    // Image uploads
    foreach (['image', 'image2'] as $imgField) {
        if (isset($_FILES[$imgField]) && $_FILES[$imgField]['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES[$imgField]['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES[$imgField]['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES[$imgField]['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', pathinfo($_FILES[$imgField]['name'], PATHINFO_FILENAME)) . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/about/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                move_uploaded_file($_FILES[$imgField]['tmp_name'], $uploadDir . $filename);

                // Delete old image
                $stmt = $pdo->query("SELECT $imgField FROM about_section LIMIT 1");
                $oldImg = $stmt->fetchColumn();
                if ($oldImg && file_exists(__DIR__ . '/../assets/images/about/' . $oldImg)) {
                    unlink(__DIR__ . '/../assets/images/about/' . $oldImg);
                }
                $updates[] = "$imgField = ?";
                $params[] = $filename;
            }
        }
    }

    $params[] = 1;
    $pdo->prepare("UPDATE about_section SET " . implode(', ', $updates) . " WHERE id = ?")->execute($params);
    $message = 'About section updated successfully!';
}

$about = $pdo->query("SELECT * FROM about_section LIMIT 1")->fetch();
$currentPage = 'about';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if ($message): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold dark:text-white">Edit About Section</h3>
    </div>
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="action" value="update">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($about['title'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Subtitle / Tagline</label>
                <input type="text" name="subtitle" value="<?= htmlspecialchars($about['subtitle'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">About Content</label>
            <textarea name="about_content" rows="6" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($about['about_content'] ?? '') ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Mission Statement</label>
                <textarea name="mission" rows="4" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($about['mission'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Vision Statement</label>
                <textarea name="vision" rows="4" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($about['vision'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Main Image (Max 2MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                <?php if ($about && $about['image'] && file_exists(__DIR__ . '/../assets/images/about/' . $about['image'])): ?>
                    <div class="mt-2 flex items-center gap-2">
                        <img src="../assets/images/about/<?= sanitize($about['image']) ?>" class="w-16 h-16 object-cover rounded-lg border">
                        <p class="text-xs text-gray-400 dark:text-gray-500">Current. Upload new to replace.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Second Image (Max 2MB)</label>
                <input type="file" name="image2" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                <?php if ($about && $about['image2'] && file_exists(__DIR__ . '/../assets/images/about/' . $about['image2'])): ?>
                    <div class="mt-2 flex items-center gap-2">
                        <img src="../assets/images/about/<?= sanitize($about['image2']) ?>" class="w-16 h-16 object-cover rounded-lg border">
                        <p class="text-xs text-gray-400 dark:text-gray-500">Current. Upload new to replace.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">Save Changes</button>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
