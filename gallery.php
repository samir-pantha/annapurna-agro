<?php
require_once 'includes/functions.php';

$type = $_GET['type'] ?? 'photo';
$category = $_GET['category'] ?? null;
$galleryItems = getGallery($type, $category);

$pageTitle = 'Gallery | Annapurna Agro Industries';
include 'includes/header.php';
?>

<header class="bg-gradient-to-br from-primary-dark to-primary text-white py-16 md:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">Gallery</h1>
        <p class="text-white/70 text-base">Explore our factory, products, events, and team</p>
    </div>
</header>

<section class="py-14" x-data="{ lightboxOpen: false, lightboxSrc: '', lightboxIndex: 0 }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Photo/Video Tabs -->
        <div class="flex gap-2 mb-4">
            <a href="gallery.php?type=photo" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $type === 'photo' ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">Photos</a>
            <a href="gallery.php?type=video" class="px-5 py-2 rounded-full text-sm font-medium transition-all <?= $type === 'video' ? 'bg-primary text-white shadow shadow-primary/25' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-primary hover:text-primary dark:hover:border-accent dark:hover:text-accent' ?>">Videos</a>
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="gallery.php?type=<?= $type ?>" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all <?= !$category ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary/5 hover:text-primary dark:hover:text-accent' ?>">All</a>
            <a href="gallery.php?type=<?= $type ?>&category=Factory" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all <?= $category === 'Factory' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary/5 hover:text-primary dark:hover:text-accent' ?>">Factory</a>
            <a href="gallery.php?type=<?= $type ?>&category=Products" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all <?= $category === 'Products' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary/5 hover:text-primary dark:hover:text-accent' ?>">Products</a>
            <a href="gallery.php?type=<?= $type ?>&category=Events" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all <?= $category === 'Events' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary/5 hover:text-primary dark:hover:text-accent' ?>">Events</a>
            <a href="gallery.php?type=<?= $type ?>&category=Team" class="px-4 py-1.5 rounded-full text-xs font-medium transition-all <?= $category === 'Team' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary/5 hover:text-primary dark:hover:text-accent' ?>">Team</a>
        </div>

        <?php if (empty($galleryItems)): ?>
            <div class="text-center py-20">
                <svg class="w-14 h-14 mx-auto text-gray-200 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                <h3 class="text-lg font-bold text-gray-400 dark:text-gray-500">Nothing here yet</h3>
                <p class="text-sm text-gray-300 dark:text-gray-600 mt-1">Gallery items will appear here once uploaded by admin.</p>
            </div>
        <?php elseif ($type === 'photo'): ?>
            <!-- Photo Grid -->
            <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4">
                <?php foreach ($galleryItems as $i => $item): ?>
                <div class="break-inside-avoid group relative rounded-xl overflow-hidden cursor-pointer"
                     @click="lightboxOpen = true; lightboxSrc = 'assets/images/<?= sanitize($item['image_path'] ?? '') ?>'; lightboxIndex = <?= $i ?>;"
                     data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
                    <?php if ($item['image_path']): ?>
                        <img src="assets/images/<?= sanitize($item['image_path']) ?>" alt="<?= sanitize($item['title']) ?>" loading="lazy" class="w-full group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="aspect-[4/3] bg-gray-50 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/></svg>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <div>
                            <span class="text-white text-sm font-semibold"><?= sanitize($item['title']) ?></span>
                            <?php if ($item['category']): ?>
                                <span class="ml-2 text-[10px] bg-white/20 text-white px-2 py-0.5 rounded"><?= sanitize($item['category']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php elseif ($type === 'video'): ?>
            <!-- Video Grid -->
            <div class="grid sm:grid-cols-2 gap-6">
                <?php foreach ($galleryItems as $item): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 shadow-sm" data-aos="fade-up">
                    <?php
                        $videoId = '';
                        if ($item['youtube_url'] && preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $item['youtube_url'], $m)) $videoId = $m[1];
                    ?>
                    <?php if ($videoId): ?>
                        <iframe src="https://www.youtube.com/embed/<?= $videoId ?>" class="w-full aspect-video" loading="lazy" allowfullscreen></iframe>
                    <?php else: ?>
                        <div class="w-full aspect-video bg-gray-50 dark:bg-gray-700 flex items-center justify-center text-gray-300 dark:text-gray-500 text-sm">No video available</div>
                    <?php endif; ?>
                    <h4 class="px-4 py-3 font-semibold text-sm text-gray-900 dark:text-white"><?= sanitize($item['title']) ?></h4>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightboxOpen" x-cloak class="fixed inset-0 z-[9999] bg-black/90 flex items-center justify-center p-4"
         @click.self="lightboxOpen = false"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <button @click="lightboxOpen = false" class="absolute top-4 right-6 text-white/60 hover:text-white text-3xl z-10">&times;</button>
        <img :src="lightboxSrc" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl">
    </div>
</section>

<?php include 'includes/footer.php'; ?>
