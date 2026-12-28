<?php
if (!isset($cfg)) $cfg = getSettings();
if (!function_exists('getSetting')) {
    require_once __DIR__ . '/functions.php';
}
$_f_phone1 = getSetting('phone_1', '+977-71-5438002');
$_f_phone2 = getSetting('phone_2', '+977-71-5614092');
$_f_email = getSetting('email', 'info@annapurnaagro.com.np');
$_f_address = getSetting('address', 'Madhawaliya VDC-8, Rupandehi, Nepal');
$_f_whatsapp = getSetting('whatsapp', '977715438002');
$_f_fb = getSetting('facebook_url', '#');
$_f_ig = getSetting('instagram_url', '#');
$_f_yt = getSetting('youtube_url', '#');
?>
    <!-- Footer -->
    <footer class="bg-primary-dark text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">

                <!-- Column 1: Logo & Tagline -->
                <div>
                    <div class="mb-4">
                        <img src="assets/images/Logo/companylogo.png" alt="Annapurna Agro Industries" class="h-14 w-auto object-contain rounded-xl p-1.5 drop-shadow-[0_0_8px_rgba(82,183,136,0.6)]" onerror="this.style.display='none'">
                    </div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-lg font-bold text-white">Annapurna <span class="text-accent">Agro</span></span>
                    </div>
                    <p class="text-sm text-white/60 leading-relaxed mb-3"><?= htmlspecialchars(getSetting('tagline', 'Nepal\'s No.1 Feed Manufacturing Company')) ?></p>
                    <p class="text-xs text-white/40 font-medium flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Est. 2007  ·  <?= htmlspecialchars($_f_address_short ?? 'Rupandehi, Nepal') ?>
                    </p>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-[2px] text-white mb-5">Quick Links</h4>
                    <ul class="space-y-2.5">
                        <li><a href="index.php" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Home</a></li>
                        <li><a href="about.php" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">About Us</a></li>
                        <li><a href="products.php" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Products</a></li>
                        <li><a href="gallery.php" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Gallery</a></li>
                        <li><a href="contact.php" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Products -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-[2px] text-white mb-5">Products</h4>
                    <ul class="space-y-2.5">
                        <li><a href="products.php?category=broiler" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Broiler Feed</a></li>
                        <li><a href="products.php?category=layer" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Layer Feed</a></li>
                        <li><a href="products.php?category=cattle" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Cattle Feed</a></li>
                        <li><a href="products.php?category=pig" class="text-sm text-white/70 hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition-colors">Pig Feed</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-[2px] text-white mb-5">Contact Us</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span class="text-sm text-white/50"><?= htmlspecialchars($_f_address) ?></span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-sm text-white/50"><?= htmlspecialchars($_f_phone1) ?></span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 text-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:<?= htmlspecialchars($_f_email) ?>" class="text-sm text-white/50 hover:text-accent transition-colors"><?= htmlspecialchars($_f_email) ?></a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-xs text-white/35">&copy; <?= date('Y') ?> Annapurna Agro Industries Pvt. Ltd. | All Rights Reserved</p>
                <p class="text-xs text-white/30">Made with &#10084; in Nepal</p>
            </div>
        </div>

        <!-- Scroll to Top -->
        <button x-data="{ visible: false }"
                @scroll.window="visible = window.scrollY > 300"
                x-show="visible" x-cloak
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
                @click="window.scrollTo({top:0,behavior:'smooth'})"
                class="fixed bottom-6 right-6 w-12 h-12 bg-accent text-white rounded-full shadow-lg shadow-accent/40 flex items-center justify-center hover:bg-primary-light hover:-translate-y-1 transition-all z-50 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 15l7-7 7 7"/></svg>
        </button>
    </footer>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- AOS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({ once: true, duration: 700 });</script>
<?php include __DIR__ . '/chatbot.php'; ?>
</body>
</html>
