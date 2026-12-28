<?php
require_once __DIR__ . '/../includes/functions.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $type = sanitize($_POST['type']);
        if ($type === 'photo' && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/{$filename}");
            $pdo->prepare("INSERT INTO gallery (title, image_path, type, category) VALUES (?, ?, ?, ?)")->execute([
                sanitize($_POST['title']), $filename, 'photo', sanitize($_POST['category'])
            ]);
        } elseif ($type === 'video') {
            $pdo->prepare("INSERT INTO gallery (title, youtube_url, type, category) VALUES (?, ?, ?, ?)")->execute([
                sanitize($_POST['title']), sanitize($_POST['youtube_url']), 'video', sanitize($_POST['category'])
            ]);
        }
        $message = 'Gallery item added.';
    } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $item = $pdo->query("SELECT image_path, type FROM gallery WHERE id = {$_POST['id']}")->fetch();
        if ($item && $item['image_path']) @unlink("../assets/images/{$item['image_path']}");
        $pdo->prepare("DELETE FROM gallery WHERE id = ?")->execute([$_POST['id']]);
        $message = 'Gallery item deleted.';
    }
}

$galleryItems = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
$currentPage = 'gallery';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (!empty($message)): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 dark:text-emerald-500 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700" x-data="{ openModal: false, galleryType: 'photo' }">

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Gallery Management</h3>
        <button type="button" @click="openModal = true" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">Upload</button>
    </div>

    <?php if (empty($galleryItems)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No gallery items yet.</p>
    <?php else: ?>
        <div class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach ($galleryItems as $item): ?>
                <div class="group bg-gray-50 dark:bg-gray-900 rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <?php if ($item['type'] === 'photo' && $item['image_path']): ?>
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="../assets/images/<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                    <?php else: ?>
                        <div class="aspect-[4/3] bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
                        </div>
                    <?php endif; ?>
                    <div class="p-3">
                        <h4 class="text-sm font-medium dark:text-gray-200 truncate"><?= sanitize($item['title']) ?></h4>
                        <div class="flex items-center gap-1.5 mt-1.5">
                            <span class="inline-flex <?= $item['type'] === 'photo' ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400' : 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' ?> text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $item['type'] ?></span>
                            <span class="inline-flex bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-[10px] font-bold px-2 py-0.5 rounded-full"><?= sanitize($item['category']) ?></span>
                        </div>
                    </div>
                    <div class="px-3 pb-3">
                        <form method="POST" onsubmit="return confirm('Delete this item?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <button type="submit" class="text-xs text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium px-3 py-1 rounded-md transition w-full text-center">Delete</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Upload Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/40" @click="openModal = false"></div>
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base dark:text-white">Upload to Gallery</h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="add">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title</label>
                    <input type="text" name="title" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Type</label>
                        <select x-model="galleryType" name="type" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                            <option value="photo">Photo</option>
                            <option value="video">Video (YouTube)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Category</label>
                        <select name="category" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                            <option>Factory</option><option>Products</option><option>Events</option><option>Team</option>
                        </select>
                    </div>
                </div>
                <div x-show="galleryType === 'photo'">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Image</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                </div>
                <div x-show="galleryType === 'video'">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">YouTube URL</label>
                    <input type="url" name="youtube_url" placeholder="https://youtube.com/watch?v=..." class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-medium py-2.5 rounded-lg transition-colors">Upload</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
