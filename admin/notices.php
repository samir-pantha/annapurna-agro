<?php
require_once __DIR__ . '/../includes/functions.php';

$message = '';
$editNotice = null;

// Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_notice_' . uniqid() . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/notices/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $image = $filename;
            }
        }
        $pdo->prepare("INSERT INTO notices (title, content, image, is_published) VALUES (?, ?, ?, ?)")->execute([
            sanitize($_POST['title']), sanitize($_POST['content']), $image, isset($_POST['is_published']) ? 1 : 0
        ]);
        $message = 'Notice published.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_notice_' . uniqid() . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/notices/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                // Delete old image
                $stmt = $pdo->prepare("SELECT image FROM notices WHERE id = ?");
                $stmt->execute([$id]);
                $oldImg = $stmt->fetchColumn();
                if ($oldImg && file_exists(__DIR__ . '/../assets/images/notices/' . $oldImg)) {
                    unlink(__DIR__ . '/../assets/images/notices/' . $oldImg);
                }
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $pdo->prepare("UPDATE notices SET title=?, content=?, image=? WHERE id=?")->execute([
                    sanitize($_POST['title']), sanitize($_POST['content']), $filename, $id
                ]);
            } else {
                $pdo->prepare("UPDATE notices SET title=?, content=? WHERE id=?")->execute([
                    sanitize($_POST['title']), sanitize($_POST['content']), $id
                ]);
            }
        } else {
            $pdo->prepare("UPDATE notices SET title=?, content=?, is_published=? WHERE id=?")->execute([
                sanitize($_POST['title']), sanitize($_POST['content']), isset($_POST['is_published']) ? 1 : 0, $id
            ]);
        }
        $message = 'Notice updated.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'unpublish' && isset($_POST['id'])) {
        $pdo->prepare("UPDATE notices SET is_published = 0 WHERE id = ?")->execute([$_POST['id']]);
        $message = 'Notice unpublished.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT image FROM notices WHERE id = ?");
        $stmt->execute([$id]);
        $oldImg = $stmt->fetchColumn();
        if ($oldImg && file_exists(__DIR__ . '/../assets/images/notices/' . $oldImg)) {
            unlink(__DIR__ . '/../assets/images/notices/' . $oldImg);
        }
        $pdo->prepare("DELETE FROM notices WHERE id = ?")->execute([$id]);
        $message = 'Notice deleted.';
    }
}

// Edit mode
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editNotice = $stmt->fetch();
}

$notices = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC")->fetchAll();
$currentPage = 'notices';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (!empty($message)): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<?php if ($editNotice): ?>
<!-- Edit Notice -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold dark:text-white">Edit Notice</h3>
        <a href="notices.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 font-medium px-3 py-1.5 rounded-lg transition">&larr; Back</a>
    </div>
    <form method="POST" enctype="multipart/form-data" class="space-y-5">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?= $editNotice['id'] ?>">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($editNotice['title']) ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Content *</label>
            <textarea name="content" rows="6" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($editNotice['content']) ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notice Image (Max 2MB, optional)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
            <?php if ($editNotice['image'] && file_exists(__DIR__ . '/../assets/images/notices/' . $editNotice['image'])): ?>
                <div class="mt-2 flex items-center gap-2">
                    <img src="../assets/images/notices/<?= sanitize($editNotice['image']) ?>" class="w-24 h-16 object-cover rounded-lg border" alt="Current image">
                    <p class="text-xs text-gray-400 dark:text-gray-500">Current. Upload new to replace.</p>
                </div>
            <?php endif; ?>
        </div>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_published" <?= $editNotice['is_published'] ? 'checked' : '' ?> class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Published</span>
        </label>
        <div class="flex items-center gap-3 pt-4 border-t border-gray-50 dark:border-gray-700">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">Update Notice</button>
            <a href="notices.php" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 font-medium transition">Cancel</a>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Notices List -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700" x-data="{ openModal: false }">

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Notice Board (<?= count($notices) ?>)</h3>
        <button type="button" @click="openModal = true" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">Publish Notice</button>
    </div>

    <?php if (empty($notices)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No notices published yet.</p>
    <?php else: ?>
        <div class="divide-y divide-gray-50 dark:divide-gray-700">
            <?php foreach ($notices as $n): ?>
            <div class="px-5 py-4 flex items-center gap-4 <?= !$n['is_published'] ? 'opacity-60' : '' ?>">
                <?php if ($n['image'] && file_exists(__DIR__ . '/../assets/images/notices/' . $n['image'])): ?>
                    <img src="../assets/images/notices/<?= sanitize($n['image']) ?>" class="w-16 h-12 object-cover rounded-lg border shrink-0" alt="">
                <?php else: ?>
                    <div class="w-16 h-12 bg-amber-50 dark:bg-amber-900/20 rounded-lg flex items-center justify-center text-amber-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                <?php endif; ?>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium dark:text-gray-200 truncate"><?= sanitize($n['title']) ?></p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5"><?= formatDate($n['created_at']) ?><?php if (!$n['is_published']): ?> · <span class="text-gray-400 dark:text-gray-500">Draft</span><?php endif; ?></p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="?edit=<?= $n['id'] ?>" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white font-medium px-3 py-1 rounded-md transition">Edit</a>
                    <?php if ($n['is_published']): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="toggle_pub" style="display:none">
                        <input type="hidden" name="id" value="<?= $n['id'] ?>">
                        <button type="submit" onclick="document.querySelector('[name=action]').value='unpublish';" class="text-xs text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-900/20 font-medium px-2 py-1 rounded-md transition">Unpublish</button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this notice?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $n['id'] ?>">
                        <button type="submit" class="text-xs text-red-500 hover:bg-red-50 font-medium px-2 py-1 rounded-md transition">Delete</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Add Notice Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/40" @click="openModal = false"></div>
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base dark:text-white">Publish Notice</h3>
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
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notice Image (Max 2MB, optional)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_published" checked class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Published</span>
                </label>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-medium py-2.5 rounded-lg transition-colors">Publish Notice</button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
