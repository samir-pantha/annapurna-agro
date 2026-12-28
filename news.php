<?php
require_once 'includes/functions.php';
$newsItems = getNews();
$pageTitle = 'News & Updates | Annapurna Agro Industries';
include 'includes/header.php';
?>

<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">News & Updates</h1>
        <p class="text-white/70 text-base">Stay informed about the latest from Annapurna Agro Industries</p>
    </div>
</header>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($newsItems)): ?>
            <div class="text-center py-20">
                <p class="text-gray-400 dark:text-gray-500">No news articles available yet.</p>
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($newsItems as $i => $item): ?>
                <article class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                    <?php if ($item['image'] && file_exists("assets/images/{$item['image']}")): ?>
                        <div class="overflow-hidden">
                            <img src="assets/images/<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['title']) ?>" loading="lazy" class="w-full aspect-[16/9] object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                    <?php else: ?>
                        <div class="w-full aspect-[16/9] bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-200 dark:text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/></svg>
                        </div>
                    <?php endif; ?>
                    <div class="p-6">
                        <span class="text-xs text-gray-300 dark:text-gray-500 font-medium"><?= formatDate($item['created_at']) ?></span>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mt-1 mb-2 group-hover:text-primary transition-colors"><?= sanitize($item['title']) ?></h3>
                        <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed"><?= sanitize(truncate(strip_tags($item['content']), 150)) ?></p>
                        <a href="news-detail.php?slug=<?= $item['slug'] ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent group-hover:gap-3 transition-all mt-4">Read More <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
