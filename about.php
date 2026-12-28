<?php
require_once 'includes/functions.php';

$about = null;
try {
    $stmt = $pdo->query("SELECT * FROM about_section WHERE id = 1");
    $about = $stmt->fetch();
} catch (Exception $e) {}

$pageTitle = $about && $about['title'] ? htmlspecialchars($about['title']) . ' | Annapurna Agro Industries' : 'About Us | Annapurna Agro Industries';
include 'includes/header.php';
?>

<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">About Us</h1>
        <p class="text-white/70 text-base"><?= htmlspecialchars($about['subtitle'] ?? 'Over 15 years of serving Nepal\'s farming community with quality feed') ?></p>
    </div>
</header>

<!-- Our Story -->
<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center" data-aos="fade-up">
            <div>
                <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">Our Story</span>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-4 mb-6 tracking-tight"><?= htmlspecialchars($about['title'] ?? 'A Legacy of Quality in Animal Nutrition') ?></h2>
                <div class="space-y-4 text-gray-500 dark:text-gray-400 leading-relaxed">
                    <p><?= nl2br(htmlspecialchars($about['about_content'] ?? 'Content about our company')) ?></p>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="bg-accent-bg dark:bg-gray-800 rounded-xl p-5 text-center">
                        <p class="text-3xl font-extrabold text-primary dark:text-accent">2007</p>
                        <p class="text-xs text-primary text-opacity-80 dark:text-accent font-medium mt-1">Established</p>
                    </div>
                    <div class="bg-accent-bg dark:bg-gray-800 rounded-xl p-5 text-center">
                        <p class="text-3xl font-extrabold text-primary dark:text-accent">Rupandehi</p>
                        <p class="text-xs text-primary text-opacity-80 dark:text-accent font-medium mt-1">Location</p>
                    </div>
                </div>
            </div>
            <div>
                <?php if ($about && $about['image2'] && file_exists('assets/images/about/' . $about['image2'])): ?>
                    <img src="assets/images/about/<?= htmlspecialchars($about['image2']) ?>" alt="About Annapurna Agro" class="w-full h-auto object-cover rounded-2xl border shadow-sm" data-aos="fade-left">
                <?php elseif ($about && $about['image'] && file_exists('assets/images/about/' . $about['image'])): ?>
                    <img src="assets/images/about/<?= htmlspecialchars($about['image']) ?>" alt="About Annapurna Agro" class="w-full h-auto object-cover rounded-2xl border shadow-sm" data-aos="fade-left">
                <?php else: ?>
                    <div class="aspect-[5/4] bg-gray-50 dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-200 dark:border-gray-700 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-200 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                            <span class="text-sm text-gray-200 dark:text-gray-600 font-medium">Company Image</span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Mission -->
<?php if ($about && $about['mission']): ?>
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">Our Mission</span>
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-4 mb-4 tracking-tight">Our Mission</h2>
        <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-lg max-w-3xl mx-auto"><?= nl2br(htmlspecialchars($about['mission'])) ?></p>
    </div>
</section>
<?php endif; ?>

<!-- Vision -->
<?php if ($about && $about['vision']): ?>
<section class="py-16 bg-white dark:bg-gray-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">Our Vision</span>
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-4 mb-4 tracking-tight">Our Vision</h2>
        <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-lg max-w-3xl mx-auto"><?= nl2br(htmlspecialchars($about['vision'])) ?></p>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
