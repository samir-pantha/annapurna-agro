<?php
require_once 'includes/functions.php';

$category = $_GET['category'] ?? null;
$products = getProducts($category);

$catLabels = [
    'broiler' => 'Broiler Feed',
    'layer' => 'Layer Feed',
    'cattle' => 'Cattle Feed',
    'pig' => 'Pig Feed',
    null => 'All Products'
];
$pageTitle = ($catLabels[$category] ?? 'All Products') . ' | Annapurna Agro Industries';
include 'includes/header.php';
?>

<!-- Page Hero -->
<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3"><?= $catLabels[$category] ?? 'All Products' ?></h1>
        <p class="text-white/70 text-base">Premium quality feed for every farming need — manufactured with care in Rupandehi, Nepal</p>
    </div>
</header>

<!-- Products -->
<section class="py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="products.php" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= !$category ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">All</a>
            <a href="products.php?category=broiler" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $category === 'broiler' ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">Broiler Feed</a>
            <a href="products.php?category=layer" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $category === 'layer' ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">Layer Feed</a>
            <a href="products.php?category=cattle" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $category === 'cattle' ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">Cattle Feed</a>
            <a href="products.php?category=pig" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $category === 'pig' ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">Pig Feed</a>
        </div>

        <?php if (empty($products)): ?>
            <div class="text-center py-20">
                <svg class="w-16 h-16 mx-auto text-gray-200 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                <h3 class="text-xl font-bold text-gray-400 dark:text-gray-500">Products Coming Soon</h3>
                <p class="text-gray-300 dark:text-gray-600 mt-1">We're updating our product catalog. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($products as $p): ?>
                <div class="group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:border-transparent transition-all duration-300 hover:-translate-y-1" data-aos="fade-up">
                    <?php
                    $pImgPath = '';
                    $pImgFile = $p['image'];
                    if ($pImgFile) {
                        if (strpos($pImgFile, '/') !== false && file_exists("assets/images/products/{$pImgFile}")) {
                            $pImgPath = "assets/images/products/{$pImgFile}";
                        } elseif (file_exists("assets/images/products/{$p['category']}/{$pImgFile}")) {
                            $pImgPath = "assets/images/products/{$p['category']}/{$pImgFile}";
                        } elseif (file_exists("assets/images/products/{$pImgFile}")) {
                            $pImgPath = "assets/images/products/{$pImgFile}";
                        }
                    }
                    ?>
                    <?php if ($pImgPath): ?>
                        <img src="<?= htmlspecialchars($pImgPath) ?>" alt="<?= sanitize($p['name']) ?>" loading="lazy" class="w-full aspect-[16/10] object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="w-full aspect-[16/10] bg-gray-50 dark:bg-gray-800 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-200 dark:text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                        </div>
                    <?php endif; ?>
                    <div class="p-6">
                        <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-300 mb-2"><?= sanitize($p['brand']) ?></span>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2"><?= sanitize($p['name']) ?></h3>
                        <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed"><?= sanitize(truncate($p['short_description'], 120)) ?></p>
                        <a href="product-detail.php?id=<?= $p['id'] ?>" class="inline-flex items-center gap-1.5 mt-5 text-sm font-semibold text-primary dark:text-accent hover:gap-3 transition-all">View Details <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
