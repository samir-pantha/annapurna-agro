<?php
require_once 'includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('products.php');

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) redirect('products.php');

$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 3");
$stmt->execute([$product['category'], $product['id']]);
$related = $stmt->fetchAll();

$pageTitle = sanitize($product['name']) . ' | Annapurna Agro Industries';
include 'includes/header.php';
?>

<section class="py-12 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="products.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent hover:text-primary-light transition mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to Products
        </a>

        <div class="grid md:grid-cols-2 gap-10 lg:gap-14 items-start" data-aos="fade-up">
            <!-- Image -->
            <div>
                <?php
                $detailImgPath = '';
                $dImgFile = $product['image'];
                if ($dImgFile) {
                    if (strpos($dImgFile, '/') !== false && file_exists("assets/images/products/{$dImgFile}")) {
                        $detailImgPath = "assets/images/products/{$dImgFile}";
                    } elseif (file_exists("assets/images/products/{$product['category']}/{$dImgFile}")) {
                        $detailImgPath = "assets/images/products/{$product['category']}/{$dImgFile}";
                    } elseif (file_exists("assets/images/products/{$dImgFile}")) {
                        $detailImgPath = "assets/images/products/{$dImgFile}";
                    }
                }
                ?>
                <?php if ($detailImgPath): ?>
                    <img src="<?= htmlspecialchars($detailImgPath) ?>" alt="<?= sanitize($product['name']) ?>" class="w-full rounded-2xl shadow-md">
                <?php else: ?>
                    <div class="w-full aspect-[4/3] bg-gray-50 dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-200 dark:border-gray-700 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-200 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                            <span class="text-sm text-gray-300 dark:text-gray-600 font-medium">Product Image</span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-white bg-primary px-3 py-1 rounded-md"><?= ucfirst(sanitize($product['category'])) ?></span>
                    <span class="text-xs font-bold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-3 py-1 rounded-md"><?= sanitize($product['brand']) ?></span>
                    <?php if ($product['is_featured']): ?>
                        <span class="text-xs font-bold text-accent bg-accent/10 px-3 py-1 rounded-md">★ Featured</span>
                    <?php endif; ?>
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-4"><?= sanitize($product['name']) ?></h1>
                <div class="text-gray-500 dark:text-gray-400 leading-relaxed space-y-3">
                    <?= nl2br(sanitize($product['full_description'])) ?>
                </div>
                <a href="contact.php" class="inline-flex items-center gap-2 bg-accent hover:bg-primary-light hover:text-white text-white font-semibold px-8 py-3.5 rounded-full transition-all duration-300 hover:shadow-lg hover:shadow-accent/25 hover:-translate-y-0.5 mt-8">
                    Inquire Now
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <?php if ($related): ?>
            <div class="mt-20">
                <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-8">Related Products</h3>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($related as $r): ?>
                        <a href="product-detail.php?id=<?= $r['id'] ?>" class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 hover:shadow-lg hover:border-primary/20 transition-all duration-300 hover:-translate-y-1 group">
                            <h4 class="text-base font-bold text-gray-900 dark:text-white group-hover:text-primary dark:group-hover:text-accent transition-colors"><?= sanitize($r['name']) ?></h4>
                            <p class="text-sm text-gray-400 dark:text-gray-500 leading-relaxed mt-1"><?= sanitize(truncate($r['short_description'], 80)) ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
