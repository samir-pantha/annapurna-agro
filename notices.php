<?php
require_once 'includes/functions.php';
$stmt = $pdo->query("SELECT * FROM notices WHERE is_published = 1 ORDER BY created_at DESC");
$notices = $stmt->fetchAll();
$pageTitle = 'Notices | Annapurna Agro Industries';
include 'includes/header.php';
?>

<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">Notice Board</h1>
        <p class="text-white/70 text-base">Latest announcements and updates from Annapurna Agro Industries</p>
    </div>
</header>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($notices)): ?>
            <div class="text-center py-16">
                <svg class="w-16 h-16 mx-auto text-gray-200 dark:text-gray-700 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <h4 class="text-lg font-semibold text-gray-400 dark:text-gray-600 mb-1">No Notices Yet</h4>
                <p class="text-sm text-gray-300 dark:text-gray-700">Check back later for updates from Annapurna Agro Industries.</p>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($notices as $n): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden hover:shadow-md transition-shadow" data-aos="fade-up">
                    <?php if ($n['image'] && file_exists('assets/images/notices/' . $n['image'])): ?>
                        <img src="assets/images/notices/<?= htmlspecialchars($n['image']) ?>" alt="<?= htmlspecialchars($n['title']) ?>" class="w-full h-48 sm:h-64 object-cover">
                    <?php endif; ?>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="inline-flex items-center gap-1 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                Notice
                            </span>
                            <span class="text-xs text-gray-400 dark:text-gray-500"><?= formatDate($n['created_at']) ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2"><?= htmlspecialchars($n['title']) ?></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed"><?= nl2br(htmlspecialchars($n['content'])) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
