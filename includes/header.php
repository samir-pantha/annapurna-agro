<?php
// Annapurna Agro Industries - Header Include
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
$_phone1 = getSetting('phone_1', '+977-71-5438002');
$_phone2 = getSetting('phone_2', '+977-71-5614092');
$_address_short = getSetting('address_short', 'Rupandehi, Nepal');
$_company_name = getSetting('company_name', 'Annapurna Agro Industries Pvt. Ltd.');
$cfg = getSettings();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth" style="transition: background-color 0.3s, color 0.3s;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Annapurna Agro Industries | Feed Manufacturing Company' ?></title>
    <meta name="description" content="<?= $pageDescription ?? "Nepal's No.1 Feed Manufacturing Company in Rupandehi. Producing high-quality broiler, layer, cattle & pig feed." ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#2d6a4f',
                        'primary-dark': '#1b4332',
                        accent: '#52b788',
                        'accent-light': '#d8f3dc',
                        'dark-navbar': '#4D674D',
                        'dark-section': '#102317',
                        'dark-body': '#010604',
                        'dark-alt': '#0E241B',
                        'dark-accent1': '#683D17',
                        'dark-accent2': '#8A5F18',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    transitionProperty: {
                        'colors': 'color, background-color, border-color',
                    }
                }
            }
        }
    </script>
    <script>
        (function() {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans text-gray-800 dark:text-gray-100 bg-white dark:bg-[#010604] antialiased transition-colors duration-300" x-data="{ mobileOpen: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 10">
    <!-- Top Bar -->
    <div class="bg-primary dark:bg-[#143022] text-white dark:text-gray-300 text-xs py-2.5 text-center font-medium tracking-wide transition-colors duration-300">
        <span class="opacity-90"><?= htmlspecialchars($_address_short) ?> | <?= htmlspecialchars($_phone1) ?> | <?= htmlspecialchars($_phone2) ?></span>
    </div>

    <!-- Navbar -->
    <nav :class="scrolled ? 'shadow-lg dark:shadow-black/50' : 'shadow-sm dark:shadow-none'"
         class="sticky top-0 z-50 bg-white dark:bg-[#0E241B] border-b border-gray-100 dark:border-[#0E241B] shadow-sm transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="index.php" class="flex items-center gap-3 flex-shrink-0">
                    <img src="assets/images/Logo/companylogo.png" alt="Annapurna Agro Industries" class="h-12 w-auto object-contain bg-primary/5 dark:bg-primary/10 rounded-xl p-1.5 drop-shadow-[0_0_8px_rgba(82,183,136,0.6)] dark:drop-shadow-[0_0_12px_rgba(82,183,136,0.8)]" onerror="this.style.display='none'">
                    <div class="leading-tight">
                        <div class="text-base font-bold text-primary-dark dark:text-white">
                            Annapurna Agro
                        </div>
                        <div class="text-[8px] font-semibold text-gray-400 dark:text-gray-500 tracking-widest uppercase">
                            Industries Pvt. Ltd.
                        </div>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <?php $current = basename($_SERVER['PHP_SELF']); ?>
                <ul class="hidden lg:flex items-center gap-1">
                    <li><a href="index.php" class="px-4 py-2 text-sm font-medium transition rounded-md <?= $current === 'index.php' ? 'text-primary border-b-2 border-primary' : 'text-gray-700 dark:text-white hover:text-primary dark:hover:text-accent dark:hover:drop-shadow-[0_0_8px_rgba(82,183,136,0.9)]' ?>">Home</a></li>

                    <!-- About Dropdown -->
                    <li class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="px-4 py-2 text-sm font-medium transition rounded-md flex items-center gap-1 <?= in_array($current, ['about.php','leadership.php','news.php']) ? 'text-primary border-b-2 border-primary' : 'text-gray-700 dark:text-white hover:text-primary dark:hover:text-accent dark:hover:drop-shadow-[0_0_8px_rgba(82,183,136,0.9)]' ?>">
                            About Us
                            <svg class="w-3 h-3 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                             class="absolute top-full left-0 mt-1 bg-white dark:bg-[#102317] rounded-xl shadow-xl dark:shadow-black/50 border border-gray-100 dark:border-[#4D674D] py-2 w-44 z-50">
                            <a href="about.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">About</a>
                            <a href="leadership.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">Leadership</a>
                            <a href="news.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">News</a>
                        </div>
                    </li>

                    <!-- Products Dropdown -->
                    <li class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="px-4 py-2 text-sm font-medium transition rounded-md flex items-center gap-1 <?= $current === 'products.php' || $current === 'product-detail.php' ? 'text-primary border-b-2 border-primary' : 'text-gray-700 dark:text-white hover:text-primary dark:hover:text-accent dark:hover:drop-shadow-[0_0_8px_rgba(82,183,136,0.9)]' ?>">
                            Products
                            <svg class="w-3 h-3 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                             class="absolute top-full left-0 mt-1 bg-white dark:bg-[#102317] rounded-xl shadow-xl dark:shadow-black/50 border border-gray-100 dark:border-[#4D674D] py-2 w-48 z-50">
                            <a href="products.php?category=broiler" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">Broiler Feed</a>
                            <a href="products.php?category=layer" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">Layer Feed</a>
                            <a href="products.php?category=cattle" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">Cattle Feed</a>
                            <a href="products.php?category=pig" class="block px-4 py-2 text-sm text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] transition">Pig Feed</a>
                        </div>
                    </li>

                    <li><a href="gallery.php" class="px-4 py-2 text-sm font-medium transition rounded-md <?= $current === 'gallery.php' ? 'text-primary border-b-2 border-primary' : 'text-gray-700 dark:text-white hover:text-primary dark:hover:text-accent dark:hover:drop-shadow-[0_0_8px_rgba(82,183,136,0.9)]' ?>">Gallery</a></li>
                    <li><a href="technical.php" class="px-4 py-2 text-sm font-medium transition rounded-md <?= $current === 'technical.php' ? 'text-primary border-b-2 border-primary' : 'text-gray-700 dark:text-white hover:text-primary dark:hover:text-accent dark:hover:drop-shadow-[0_0_8px_rgba(82,183,136,0.9)]' ?>">Technical Support</a></li>
                </ul>

                <!-- CTA + Mobile Button + Dark Toggle -->
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle -->
                    <button id="themeToggle" onclick="toggleTheme()" class="relative w-10 h-10 rounded-full flex items-center justify-center bg-white dark:bg-white shadow-md border border-gray-200 dark:border-gray-300 hover:scale-110 active:scale-95 transition-all duration-300" title="Toggle dark mode" aria-label="Toggle dark mode">
                        <!-- SUN — visible in light mode -->
                        <svg class="w-5 h-5 text-gray-900 absolute transition-all duration-300 opacity-100 rotate-0 scale-100 dark:opacity-0 dark:-rotate-90 dark:scale-50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                        <!-- MOON — visible in dark mode -->
                        <svg class="w-5 h-5 text-gray-500 absolute transition-all duration-300 opacity-0 rotate-90 scale-50 dark:opacity-100 dark:rotate-0 dark:scale-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                    <a href="contact.php" class="hidden lg:inline-flex items-center bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                        Contact Us
                    </a>
                    <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                        <svg x-show="!mobileOpen" class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 -translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 -translate-y-4"
             class="lg:hidden bg-white dark:bg-[#102317] border-t border-gray-100 dark:border-[#4D674D] shadow-lg">
            <!-- Mobile theme toggle -->
            <div class="flex justify-end px-4 pt-3">
                <button onclick="toggleTheme()" class="relative w-10 h-10 rounded-full flex items-center justify-center bg-white dark:bg-white shadow-md border border-gray-200 dark:border-gray-300 hover:scale-110 active:scale-95 transition-all duration-300" title="Toggle dark mode" aria-label="Toggle dark mode">
                    <svg class="w-5 h-5 text-gray-900 absolute transition-all duration-300 opacity-100 rotate-0 scale-100 dark:opacity-0 dark:-rotate-90 dark:scale-50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                    <svg class="w-5 h-5 text-gray-500 absolute transition-all duration-300 opacity-0 rotate-90 scale-50 dark:opacity-100 dark:rotate-0 dark:scale-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
            <div class="px-4 pb-3 space-y-1">
                <a href="index.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">Home</a>
                <a href="about.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">About Us</a>
                <a href="leadership.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">Leadership</a>
                <a href="news.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">News</a>
                <a href="products.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">Products</a>
                <a href="gallery.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">Gallery</a>
                <a href="technical.php" @click="mobileOpen = false" class="block px-4 py-3 text-sm font-medium text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-[#0E241B] dark:hover:text-accent dark:hover:drop-shadow-[0_0_6px_rgba(82,183,136,0.8)] rounded-lg transition">Technical Support</a>
                <a href="contact.php" @click="mobileOpen = false" class="block mt-2 text-center bg-primary dark:hover:bg-[#683D17] text-white text-sm font-semibold px-4 py-3 rounded-lg hover:bg-primary-dark transition">Contact Us</a>
            </div>
        </div>
    </nav>
<script>
function toggleTheme() {
    const html = document.documentElement;
    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    }
}
</script>