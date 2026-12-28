<?php
require_once 'includes/functions.php';

$category = $_GET['category'] ?? null;
$sql = "SELECT * FROM technical_support WHERE 1=1";
$params = [];
if ($category) { $sql .= " AND category = ?"; $params[] = $category; }
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $articles = $stmt->fetchAll();

$catLabels = ['khor_management' => 'Khoor Management', 'vaccination' => 'Vaccination', 'brooding' => 'Brooding', 'feed_medicine' => 'Feed & Medicine'];

$pageTitle = 'Technical Support | Annapurna Agro Industries';
include 'includes/header.php';
?>

<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">Technical Support</h1>
        <p class="text-white/70 text-base">Expert farming advice and technical guides from our team</p>
    </div>
</header>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Category Filters -->
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="technical.php" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= !$category ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">All</a>
            <?php foreach ($catLabels as $key => $label): ?>
                <a href="technical.php?category=<?= $key ?>" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $category === $key ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($articles)): ?>
            <div class="text-center py-20">
                <svg class="w-14 h-14 mx-auto text-gray-200 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                <h3 class="text-lg font-bold text-gray-400 dark:text-gray-500">Coming Soon</h3>
                <p class="text-sm text-gray-300 dark:text-gray-600 mt-1">Technical articles will be available here shortly.</p>
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($articles as $i => $article): ?>
                <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 hover:shadow-xl hover:border-primary/10 transition-all duration-300 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 rounded"><?= $catLabels[$article['category']] ?? $article['category'] ?></span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mt-3 mb-2"><?= sanitize($article['title']) ?></h3>
                    <p class="text-sm text-gray-400 dark:text-gray-500 leading-relaxed"><?= sanitize(truncate(strip_tags($article['content']), 120)) ?></p>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-xs text-gray-300 dark:text-gray-500"><?= formatDate($article['created_at']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
