<?php
require_once 'includes/functions.php';
$team = getLeadership();
$pageTitle = 'Leadership | Annapurna Agro Industries';
include 'includes/header.php';
?>

<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">Leadership Team</h1>
        <p class="text-white/70 text-base">Meet the people driving Nepal's agricultural growth</p>
    </div>
</header>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($team)): ?>
            <div class="text-center py-20">
                <p class="text-gray-400 dark:text-gray-500">Leadership information will be available soon.</p>
            </div>
        <?php else: ?>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($team as $member): ?>
                <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 text-center hover:shadow-xl hover:border-primary/10 transition-all duration-300 hover:-translate-y-1" data-aos="fade-up">
                    <!-- Photo -->
                    <?php if ($member['image'] && file_exists("assets/images/leadership/{$member['image']}")): ?>
                        <img src="assets/images/leadership/<?= sanitize($member['image']) ?>" alt="<?= sanitize($member['name']) ?>" class="w-24 h-24 rounded-full object-cover mx-auto mb-5 shadow-md border-2 border-primary/10">
                    <?php else: ?>
                        <div class="w-24 h-24 bg-gradient-to-br from-primary to-accent rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-5 shadow-md"><?= strtoupper(substr($member['name'], 0, 1)) ?></div>
                    <?php endif; ?>

                    <h3 class="text-lg font-bold text-gray-900 dark:text-white"><?= sanitize($member['name']) ?></h3>
                    <span class="inline-block text-sm font-semibold text-primary dark:text-accent mt-1"><?= sanitize($member['position']) ?></span>
                    <p class="text-sm text-gray-400 dark:text-gray-500 leading-relaxed mt-3"><?= nl2br(sanitize($member['bio'])) ?></p>

                    <!-- Contact -->
                    <?php if (!empty($member['email']) || !empty($member['phone'])): ?>
                    <div class="mt-4 pt-4 border-t border-gray-50 dark:border-gray-700 flex items-center justify-center gap-3">
                        <?php if (!empty($member['email'])): ?>
                        <a href="mailto:<?= sanitize($member['email']) ?>" class="inline-flex items-center gap-1 text-xs text-primary dark:text-accent hover:underline" title="Email">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 4l10 6 10-6"/></svg>
                            Email
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($member['phone'])): ?>
                        <a href="tel:<?= sanitize($member['phone']) ?>" class="inline-flex items-center gap-1 text-xs text-primary dark:text-accent hover:underline" title="Call">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 2h4l2 5-3 4.5a13.5 13.5 0 006.5 6.5L17 15l5-3 2 2v4a2 2 0 01-2 2A16 16 0 013 2z"/></svg>
                            Call
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
