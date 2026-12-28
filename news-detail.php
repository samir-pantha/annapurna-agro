<?php
require_once 'includes/functions.php';
$slug = $_GET['slug'] ?? '';
if (!$slug) redirect('news.php');
$stmt = $pdo->prepare("SELECT * FROM news WHERE slug = ? AND is_published = 1");
$stmt->execute([$slug]);
$article = $stmt->fetch();
if (!$article) redirect('news.php');

$pageTitle = sanitize($article['title']) . ' | Annapurna Agro Industries';
include 'includes/header.php';
?>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="news.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent hover:text-primary-light transition mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to News
        </a>
        <article data-aos="fade-up">
            <span class="text-xs text-gray-400 dark:text-gray-500 font-medium"><?= formatDate($article['created_at']) ?> &middot; By <?= sanitize($article['author']) ?></span>
            <h1 class="text-2xl md:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight mt-3 mb-6"><?= sanitize($article['title']) ?></h1>
            <?php if ($article['image'] && file_exists("assets/images/{$article['image']}")): ?>
                <img src="assets/images/<?= sanitize($article['image']) ?>" alt="<?= sanitize($article['title']) ?>" class="w-full rounded-2xl mb-8 shadow-sm">
            <?php endif; ?>
            <div class="prose prose-gray dark:prose-invert max-w-none text-gray-500 dark:text-gray-400 leading-relaxed">
                <?= nl2br(sanitize($article['content'])) ?>
            </div>
        </article>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
