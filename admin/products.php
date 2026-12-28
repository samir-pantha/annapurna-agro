<?php
require_once __DIR__ . '/../includes/functions.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $name = sanitize($_POST['name']);
        $category = sanitize($_POST['category']);
        $brand = sanitize($_POST['brand']);
        $short_desc = sanitize($_POST['short_description']);
        $full_desc = sanitize($_POST['full_description']);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;

        // Image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)) . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/products/' . $category . '/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                // Move old product image if re-categorizing
                $image = $category . '/' . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
            }
        }

        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO products (name, category, brand, short_description, full_description, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category, $brand, $short_desc, $full_desc, $image, $is_featured]);
            $message = 'Product added successfully!';
        } else {
            $id = (int)$_POST['id'];
            if ($image) {
                $stmt = $pdo->prepare("SELECT image, category FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $old = $stmt->fetch();
                $oldImg = $old['image'];
                $oldCat = $old['category'];
                $oldDir = __DIR__ . '/../assets/images/products/' . $oldCat . '/';
                if ($oldImg && file_exists($oldDir . $oldImg)) {
                    unlink($oldDir . $oldImg);
                }
                $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, brand=?, short_description=?, full_description=?, image=?, is_featured=? WHERE id=?");
                $stmt->execute([$name, $category, $brand, $short_desc, $full_desc, $image, $is_featured, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, brand=?, short_description=?, full_description=?, is_featured=? WHERE id=?");
                $stmt->execute([$name, $category, $brand, $short_desc, $full_desc, $is_featured, $id]);
            }
            $message = 'Product updated successfully!';
        }
    } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT image, category FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $old = $stmt->fetch();
        $oldImg = $old['image'];
        $oldCat = $old['category'];
        if ($oldImg && file_exists(__DIR__ . '/../assets/images/products/' . $oldImg)) {
            unlink(__DIR__ . '/../assets/images/products/' . $oldImg);
        } elseif ($oldCat && $oldImg && file_exists(__DIR__ . '/../assets/images/products/' . $oldCat . '/' . $oldImg)) {
            unlink(__DIR__ . '/../assets/images/products/' . $oldCat . '/' . $oldImg);
        }
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        $message = 'Product deleted!';
    }
}

/* ---- Pagination ---- */
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$total = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalPages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

$addMode = isset($_GET['action']) && $_GET['action'] === 'add';
$currentPage = 'products';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if ($message): ?>
<div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 dark:text-emerald-500 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<?php if ($editProduct || $addMode): ?>
    <!-- Add/Edit Product Form -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold dark:text-white"><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h3>
            <a href="products.php" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 font-medium px-3 py-1.5 rounded-lg transition">&larr; Back</a>
        </div>
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="action" value="<?= $editProduct ? 'edit' : 'add' ?>">
            <?php if ($editProduct): ?><input type="hidden" name="id" value="<?= $editProduct['id'] ?>"><?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Product Name *</label>
                    <input type="text" name="name" value="<?= sanitize($editProduct['name'] ?? '') ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Category *</label>
                    <select name="category" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        <option value="broiler" <?= ($editProduct['category'] ?? '') === 'broiler' ? 'selected' : '' ?>>Broiler Feed</option>
                        <option value="layer" <?= ($editProduct['category'] ?? '') === 'layer' ? 'selected' : '' ?>>Layer Feed</option>
                        <option value="cattle" <?= ($editProduct['category'] ?? '') === 'cattle' ? 'selected' : '' ?>>Cattle Feed</option>
                        <option value="pig" <?= ($editProduct['category'] ?? '') === 'pig' ? 'selected' : '' ?>>Pig Feed</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Brand Name *</label>
                <input type="text" name="brand" value="<?= sanitize($editProduct['brand'] ?? '') ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Short Description *</label>
                <input type="text" name="short_description" value="<?= sanitize($editProduct['short_description'] ?? '') ?>" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Full Description *</label>
                <textarea name="full_description" rows="6" required class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= sanitize($editProduct['full_description'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Product Image (Max 2MB)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
                    <?php if ($editProduct && $editProduct['image']):
                        $curImg = $editProduct['image'];
                        $curCat = $editProduct['category'];
                        $imgPath = '';
                        if (strpos($curImg, '/') !== false && file_exists(__DIR__ . '/../assets/images/products/' . $curImg)) {
                            $imgPath = '../assets/images/products/' . $curImg;
                        } elseif (file_exists(__DIR__ . '/../assets/images/products/' . $curCat . '/' . $curImg)) {
                            $imgPath = '../assets/images/products/' . $curCat . '/' . $curImg;
                        } elseif (file_exists(__DIR__ . '/../assets/images/products/' . $curImg)) {
                            $imgPath = '../assets/images/products/' . $curImg;
                        }
                        if ($imgPath):
                    ?>
                        <img src="<?= htmlspecialchars($imgPath) ?>" class="mt-2 w-20 h-20 object-cover rounded-lg border" alt="Current image">
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Current image. Upload new one to replace it.</p>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
                <div class="flex items-end">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" <?= ($editProduct['is_featured'] ?? 0) ? 'checked' : '' ?> class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
                        <span class="text-sm font-medium dark:text-gray-300">Featured Product</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-50 dark:border-gray-700">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">Save Changes</button>
                <a href="products.php" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 font-medium transition">Cancel</a>
            </div>
        </form>
    </div>

<?php else: ?>
    <!-- Product List -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
            <h3 class="text-base font-bold dark:text-white">All Products (<?= $total ?>)</h3>
            <a href="products.php?action=add" class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">+ Add Product</a>
        </div>

        <?php if (empty($products)): ?>
            <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-10">No products yet. Add your first product!</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3">Image</th><th class="px-5 py-3">Name</th><th class="px-5 py-3 hidden sm:table-cell">Category</th><th class="px-5 py-3 hidden md:table-cell">Brand</th><th class="px-5 py-3 hidden lg:table-cell">Featured</th><th class="px-5 py-3">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                        <?php foreach ($products as $p): ?>
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-5 py-3">
                                <?php
                                $pImg = $p['image'];
                                $pCat = $p['category'];
                                $pPath = '';
                                if (strpos($pImg, '/') !== false && file_exists(__DIR__ . '/../assets/images/products/' . $pImg)) {
                                    $pPath = '../assets/images/products/' . $pImg;
                                } elseif (file_exists(__DIR__ . '/../assets/images/products/' . $pCat . '/' . $pImg)) {
                                    $pPath = '../assets/images/products/' . $pCat . '/' . $pImg;
                                } elseif ($pImg && file_exists(__DIR__ . '/../assets/images/products/' . $pImg)) {
                                    $pPath = '../assets/images/products/' . $pImg;
                                }
                                ?>
                                <?php if ($pPath): ?>
                                    <img src="<?= htmlspecialchars($pPath) ?>" alt="" class="w-10 h-10 object-cover rounded-lg border">
                                <?php else: ?>
                                    <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-lg text-gray-300 dark:text-gray-500">□</div>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3 font-medium dark:text-gray-200"><?= sanitize($p['name']) ?></td>
                            <td class="px-5 py-3 hidden sm:table-cell">
                                <?php
                                    $badge = match($p['category']) { 'broiler' => 'bg-sky-50 dark:bg-sky-900/30 text-sky-700 dark:text-sky-400', 'layer' => 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400', 'cattle' => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400', 'pig' => 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' };
                                ?>
                                <span class="inline-flex <?= $badge ?> text-[10px] font-bold px-2 py-0.5 rounded-full"><?= ucfirst(sanitize($p['category'])) ?></span>
                            </td>
                            <td class="px-5 py-3 hidden md:table-cell dark:text-gray-400"><?= sanitize($p['brand']) ?></td>
                            <td class="px-5 py-3 hidden lg:table-cell">
                                <?= $p['is_featured'] ? '<span class="inline-flex bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">Yes</span>' : '<span class="inline-flex bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-[10px] font-bold px-2 py-0.5 rounded-full">No</span>' ?>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="?edit=<?= $p['id'] ?>" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white font-medium px-3 py-1 rounded-md transition">Edit</a>
                                    <form method="POST" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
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

        <?php if ($totalPages > 1): ?>
            <div class="flex items-center justify-center gap-1 px-5 py-4 border-t border-gray-50 dark:border-gray-700">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="w-8 h-8 flex items-center justify-center text-xs font-medium rounded-lg transition <?= $i === $page ? 'bg-primary text-white' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
