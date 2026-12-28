<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/mail-helper.php';
if (!isAdmin()) redirect('login.php');

$stmt = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0");
$unreadCount = $stmt->fetchColumn();
$unreadAlerts = getUnreadAlerts();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Annapurna Agro Industries</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#2d6a4f', 'primary-dark': '#1b4332', 'primary-light': '#40916c', accent: '#52b788', 'accent-bg': '#d8f3dc' }, fontFamily: { sans: ['Poppins', 'sans-serif'] } } } }
    </script>
    <script>
        (function() {
            try {
                const s = localStorage.getItem('theme');
                if (s === 'dark') document.documentElement.classList.add('dark');
            } catch(e) {}
        })();
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 font-sans text-gray-900 dark:text-gray-100" x-data="{ sidebarOpen: false }">

<!-- Mobile Overlay -->
<div x-show="sidebarOpen" x-cloak class="fixed inset-0 bg-black/40 z-40 transition-opacity" @click="sidebarOpen = false"></div>

<!-- Sidebar -->
<aside class="fixed top-0 left-0 h-screen w-64 bg-primary-dark text-white z-50 flex flex-col transition-transform duration-300 lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <img src="../assets/images/Logo/companylogo.png" alt="Annapurna Agro" class="h-10 w-auto object-contain bg-white/10 rounded-lg p-1 drop-shadow-[0_0_8px_rgba(82,183,136,0.6)]" onerror="this.style.display='none'">
        <span class="font-bold text-sm tracking-wide">Admin Panel</span>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
        <?php
        $links = [
            ['href' => 'index.php',         'label' => 'Dashboard',       'icon' => '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1z"/>'],
            ['href' => 'products.php',      'label' => 'Products',        'icon' => '<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
            ['href' => 'gallery.php',       'label' => 'Gallery',         'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>'],
            ['href' => 'notices.php',      'label' => 'Notices',         'icon' => '<path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>'],
            ['href' => 'news.php',          'label' => 'News',            'icon' => '<path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/><circle cx="7" cy="10" r="1.5"/>'],
            ['href' => 'about.php',         'label' => 'About Section',   'icon' => '<path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['href' => 'leadership.php',    'label' => 'Leadership',      'icon' => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>'],
            ['href' => 'settings.php',      'label' => 'Settings',        'icon' => '<path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/>'],
            ['href' => 'alerts.php',        'label' => 'Security Alerts',   'icon' => '<path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>'],
            ['href' => 'contacts.php',      'label' => 'Inquiries',       'icon' => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>'],
            ['href' => 'technical.php',     'label' => 'Technical Support','icon' => '<path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>'],
        ];
        foreach ($links as $l):
            $active = $currentPage === basename($l['href'], '.php');
        ?>
        <a href="<?= $l['href'] ?>" @click="sidebarOpen = false" class="flex items-center gap-3 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors <?= $active ? 'bg-white/10 text-white' : 'text-white/60 hover:bg-white/5 hover:text-white' ?>">
            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><?= $l['icon'] ?></svg>
            <?= $l['label'] ?>
            <?php if ($l['label'] === 'Inquiries' && $unreadCount > 0): ?>
                <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $unreadCount ?></span>
            <?php endif; ?>
            <?php if ($l['label'] === 'Security Alerts' && $unreadAlerts > 0): ?>
                <span class="ml-auto bg-amber-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $unreadAlerts ?></span>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="border-t border-white/10 px-3 py-4 space-y-0.5">
        <?= $currentPage === 'password' ? '' : '<a href="password.php" @click="sidebarOpen = false" class="flex items-center gap-3 text-sm font-medium px-4 py-2.5 text-white/60 hover:bg-white/5 hover:text-white rounded-lg transition-colors"><svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>Change Password</a>' ?>
        <a href="../index.php" class="flex items-center gap-3 text-sm font-medium px-4 py-2.5 text-white/60 hover:bg-white/5 hover:text-white rounded-lg transition-colors">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v7a2 2 0 002 2h11a2 2 0 002-2v-4m-9 4l4 4m0-4l-4 4"/><path d="M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/><rect x="8" y="11" width="8" height="6" rx="1"/></svg>
            View Website
        </a>
        <a href="logout.php" class="flex items-center gap-3 text-sm font-medium px-4 py-2.5 text-white/60 hover:bg-red-500/20 hover:text-red-300 rounded-lg transition-colors">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            Logout
        </a>
    </div>
</aside>

<!-- Main Content -->
<div class="lg:ml-64 min-h-screen">
    <!-- Topbar -->
    <header class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-xl font-bold text-gray-900 dark:text-white"><?= ucfirst(str_replace('-', ' ', $currentPage)) ?></h1>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-400 dark:text-gray-500 hidden sm:block"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
            <button onclick="toggleTheme()" class="relative w-10 h-10 rounded-full flex items-center justify-center bg-white dark:bg-white shadow-md border border-gray-200 dark:border-gray-300 hover:scale-110 active:scale-95 transition-all duration-300" title="Toggle dark mode">
                <svg class="w-4 h-4 text-gray-900 absolute transition-all duration-300 opacity-100 rotate-0 scale-100 dark:opacity-0 dark:-rotate-90 dark:scale-50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                <svg class="w-4 h-4 text-gray-500 absolute transition-all duration-300 opacity-0 rotate-90 scale-50 dark:opacity-100 dark:rotate-0 dark:scale-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"/></svg>
            </button>
            <a href="logout.php" class="text-xs bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 font-medium px-3 py-1.5 rounded-lg transition">Logout</a>
        </div>
    </header>
    <main class="p-4 lg:p-8">
