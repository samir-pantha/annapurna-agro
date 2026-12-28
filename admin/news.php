<?php
require_once __DIR__ . '/../includes/functions.php';

$message = '';
$editNews = null;

// Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $_POST['title']), '-'));
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)) . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/news/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $image = $filename;
            }
        }
        $pdo->prepare("INSERT INTO news (title, slug, content, image, author, is_published) VALUES (?, ?, ?, ?, ?, ?)")->execute([
            sanitize($_POST['title']), $slug, sanitize($_POST['content']),
            $image, sanitize($_SESSION['admin_name']), isset($_POST['is_published']) ? 1 : 0
        ]);
        $message = 'News added successfully.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $_POST['title']), '-'));
        $stmt = $pdo->query("SELECT image FROM news WHERE id = {$id}");
        $image = $stmt->fetchColumn();
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)) . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/news/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                // Delete old image
                $oldImg = $stmt->fetchColumn();
                if ($oldImg && file_exists(__DIR__ . '/../assets/images/news/' . $oldImg)) {
                    unlink(__DIR__ . '/../assets/images/news/' . $oldImg);
                }
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $pdo->prepare("UPDATE news SET title=?, slug=?, content=?, image=? WHERE id=?")->execute([
                    sanitize($_POST['title']), $slug, sanitize($_POST['content']), $filename, $id
                ]);
            } else {
                $pdo->prepare("UPDATE news SET title=?, slug=?, content=? WHERE id=?")->execute([
                    sanitize($_POST['title']), $slug, sanitize($_POST['content']), $id
                ]);
            }
        } else {
            $pdo->prepare("UPDATE news SET title=?, slug=?, content=?, is_published=? WHERE id=?")->execute([
                sanitize($_POST['title']), $slug, sanitize($_POST['content']), isset($_POST['is_published']) ? 1 : 0, $id
            ]);
        }
        $message = 'News updated successfully.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'toggle_publish' && isset($_POST['id'])) {
        $pdo->prepare("UPDATE news SET is_published = NOT is_published WHERE id = ?")->execute([$_POST['id']]);
        $message = 'News status updated.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
        $stmt->execute([$id]);
        $oldImg = $stmt->fetchColumn();
        if ($oldImg && file_exists(__DIR__ . '/../assets/images/news/' . $oldImg)) {
            unlink(__DIR__ . '/../assets/images/news/' . $oldImg);
        }
        $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
        $message = 'News deleted.';
    }
}

// Edit mode
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editNews = $stmt->fetch();
}

$news = $pdo->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll();
$currentPage = 'news';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (!empty($message)): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<?php if ($editNews): ?>
<!-- Edit News -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold dark:text-white">Edit: <?= htmlspecialchars($editNews['title']) ?></h3>
        <a href="news.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 font-medium px-3 py-1.5 rounded-lg transition">&larr; Back</a>
    </div>
    <form method="POST" enctype="multipart/form-data" class="space-y-5">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?= $editNews['id'] ?>">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($editNews['title']) ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Content *</label>
            <textarea name="content" rows="6" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($editNews['content']) ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Cover Image (Max 2MB)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
            <?php if ($editNews['image'] && file_exists(__DIR__ . '/../assets/images/news/' . $editNews['image'])): ?>
                <div class="mt-2 flex items-center gap-2">
                    <img src="../assets/images/news/<?= sanitize($editNews['image']) ?>" class="w-20 h-20 object-cover rounded-lg border" alt="Current image">
                    <p class="text-xs text-gray-400 dark:text-gray-500">Current image. Upload new to replace.</p>
                </div>
            <?php endif; ?>
        </div>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_published" <?= $editNews['is_published'] ? 'checked' : '' ?> class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Published</span>
        </label>
        <div class="flex items-center gap-3 pt-4 border-t border-gray-50 dark:border-gray-700">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">Update News</button>
            <a href="news.php" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 font-medium transition">Cancel</a>
        </div>
    </form>
</div>

<?php else: ?>
<!-- News List -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700" x-data="{ openModal: false }">

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">News & Updates (<?= count($news) ?>)</h3>
        <button type="button" @click="openModal = true" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">Add News</button>
    </div>

    <?php if (empty($news)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No news articles yet.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3">Image</th><th class="px-5 py-3">Title</th><th class="px-5 py-3 hidden sm:table-cell">Date</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($news as $n): ?>
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-5 py-3">
                            <?php if ($n['image'] && file_exists(__DIR__ . '/../assets/images/news/' . $n['image'])): ?>
                                <img src="../assets/images/news/<?= sanitize($n['image']) ?>" class="w-10 h-10 object-cover rounded-lg border">
                            <?php else: ?>
                                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-lg text-gray-300 dark:text-gray-500">□</div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($n['title']) ?></td>
                        <td class="px-5 py-3 hidden sm:table-cell text-xs text-gray-400 dark:text-gray-500"><?= formatDate($n['created_at']) ?></td>
                        <td class="px-5 py-3">
                            <?php if ($n['is_published']): ?>
                                <span class="inline-flex bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Published</span>
                            <?php else: ?>
                                <span class="inline-flex bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="?edit=<?= $n['id'] ?>" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white font-medium px-3 py-1 rounded-md transition">Edit</a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle_publish">
                                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                                    <button type="submit" class="text-xs <?= $n['is_published'] ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' ?> font-medium px-3 py-1 rounded-md transition">
                                        <?= $n['is_published'] ? 'Unpublish' : 'Publish' ?>
                                    </button>
                                </form>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this news?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                                    <button type="submit" class="text-xs text-red-500 hover:bg-red-50 font-medium px-3 py-1 rounded-md transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Add News Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/40" @click="openModal = false"></div>
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base dark:text-white">Add News</h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 dark:text-gray-300 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="add">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Content *</label>
                    <textarea name="content" rows="6" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Cover Image (Max 2MB)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_published" checked class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Published</span>
                </label>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-medium py-2.5 rounded-lg transition-colors">Save News</button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
