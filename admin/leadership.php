<?php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$message = '';
$editMember = null;

// Add / Update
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
                $filename = time() . '_leader_' . uniqid() . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/leadership/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $image = $filename;
            }
        }
        $pdo->prepare("INSERT INTO leadership (name, position, bio, image, display_order, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?)")->execute([
            sanitize($_POST['name']), sanitize($_POST['position']), sanitize($_POST['bio']),
            $image, (int)($_POST['display_order']), sanitize($_POST['email']), sanitize($_POST['phone'])
        ]);
        $message = 'Team member added.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_leader_' . uniqid() . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/leadership/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
                $image = $filename;
                // Delete old image
                $stmt = $pdo->prepare("SELECT image FROM leadership WHERE id = ?");
                $stmt->execute([$id]);
                $oldImg = $stmt->fetchColumn();
                if ($oldImg && file_exists(__DIR__ . '/../assets/images/leadership/' . $oldImg)) {
                    unlink(__DIR__ . '/../assets/images/leadership/' . $oldImg);
                }
                $pdo->prepare("UPDATE leadership SET name=?, position=?, bio=?, image=?, display_order=?, email=?, phone=? WHERE id=?")->execute([
                    sanitize($_POST['name']), sanitize($_POST['position']), sanitize($_POST['bio']),
                    $image, (int)($_POST['display_order']), sanitize($_POST['email']), sanitize($_POST['phone']), $id
                ]);
            } else {
                $pdo->prepare("UPDATE leadership SET name=?, position=?, bio=?, display_order=?, email=?, phone=? WHERE id=?")->execute([
                    sanitize($_POST['name']), sanitize($_POST['position']), sanitize($_POST['bio']),
                    (int)($_POST['display_order']), sanitize($_POST['email']), sanitize($_POST['phone']), $id
                ]);
            }
        } else {
            $pdo->prepare("UPDATE leadership SET name=?, position=?, bio=?, display_order=?, email=?, phone=? WHERE id=?")->execute([
                sanitize($_POST['name']), sanitize($_POST['position']), sanitize($_POST['bio']),
                (int)($_POST['display_order']), sanitize($_POST['email']), sanitize($_POST['phone']), $id
            ]);
        }
        $message = 'Team member updated.';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT image FROM leadership WHERE id = ?");
        $stmt->execute([$id]);
        $oldImg = $stmt->fetchColumn();
        if ($oldImg && file_exists(__DIR__ . '/../assets/images/leadership/' . $oldImg)) {
            unlink(__DIR__ . '/../assets/images/leadership/' . $oldImg);
        }
        $pdo->prepare("DELETE FROM leadership WHERE id = ?")->execute([$id]);
        $message = 'Team member removed.';
    }
}

// Edit mode
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM leadership WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editMember = $stmt->fetch();
}

$team = $pdo->query("SELECT * FROM leadership ORDER BY display_order")->fetchAll();
$currentPage = 'leadership';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if (!empty($message)): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 dark:text-emerald-500 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<?php if ($editMember): ?>
<!-- Edit Mode -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold dark:text-white">Edit: <?= htmlspecialchars($editMember['name']) ?></h3>
        <a href="leadership.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 font-medium px-3 py-1.5 rounded-lg transition">&larr; Back</a>
    </div>
    <form method="POST" enctype="multipart/form-data" class="space-y-5">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?= $editMember['id'] ?>">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($editMember['name']) ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Position *</label>
                <input type="text" name="position" value="<?= htmlspecialchars($editMember['position']) ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Bio / Introduction</label>
            <textarea name="bio" rows="4" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($editMember['bio']) ?></textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($editMember['email'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($editMember['phone'] ?? '') ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Display Order</label>
                <input type="number" name="display_order" value="<?= $editMember['display_order'] ?>" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Photo (Max 2MB)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
            <?php if ($editMember['image'] && file_exists(__DIR__ . '/../assets/images/leadership/' . $editMember['image'])): ?>
                <div class="mt-2 flex items-center gap-2">
                    <img src="../assets/images/leadership/<?= sanitize($editMember['image']) ?>" class="w-16 h-16 object-cover rounded-full border shadow-sm" alt="Current photo">
                    <p class="text-xs text-gray-400 dark:text-gray-500">Current photo. Upload new to replace.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="flex items-center gap-3 pt-4 border-t border-gray-50 dark:border-gray-700">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">Update Member</button>
            <a href="leadership.php" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 font-medium transition">Cancel</a>
        </div>
    </form>
</div>

<?php else: ?>
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700" x-data="{ openModal: false }">

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <h3 class="text-base font-bold dark:text-white">Leadership Team</h3>
        <button type="button" @click="openModal = true" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">Add Member</button>
    </div>

    <?php if (empty($team)): ?>
        <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No team members added yet.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    <th class="px-5 py-3">Photo</th><th class="px-5 py-3">Name</th><th class="px-5 py-3 hidden sm:table-cell">Position</th><th class="px-5 py-3 hidden md:table-cell">Email</th><th class="px-5 py-3 hidden lg:table-cell">Order</th><th class="px-5 py-3">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($team as $m): ?>
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="px-5 py-3">
                            <?php if ($m['image'] && file_exists(__DIR__ . '/../assets/images/leadership/' . $m['image'])): ?>
                                <img src="../assets/images/leadership/<?= sanitize($m['image']) ?>" class="w-10 h-10 rounded-full object-cover border" alt="">
                            <?php else: ?>
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-accent rounded-full flex items-center justify-center text-white text-sm font-bold"><?= strtoupper(substr($m['name'], 0, 1)) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($m['name']) ?></td>
                        <td class="px-5 py-3 hidden sm:table-cell text-gray-500 dark:text-gray-400"><?= sanitize($m['position']) ?></td>
                        <td class="px-5 py-3 hidden md:table-cell text-gray-400 text-xs"><?= sanitize($m['email'] ?? '') ?></td>
                        <td class="px-5 py-3 hidden lg:table-cell dark:text-gray-400"><?= $m['display_order'] ?></td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="?edit=<?= $m['id'] ?>" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white font-medium px-3 py-1 rounded-md transition">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Remove this member?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                    <button type="submit" class="text-xs text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium px-3 py-1 rounded-md transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Add Member Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/40" @click="openModal = false"></div>
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base dark:text-white">Add Team Member</h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="add">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Name *</label>
                        <input type="text" name="name" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Position *</label>
                        <input type="text" name="position" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Bio / Introduction</label>
                    <textarea name="bio" rows="4" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                        <input type="email" name="email" placeholder="email@example.com" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone</label>
                        <input type="text" name="phone" placeholder="+977-98XXXXXXXX" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Display Order</label>
                        <input type="number" name="display_order" value="1" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Photo (Max 2MB)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-medium py-2.5 rounded-lg transition-colors">Save Member</button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
