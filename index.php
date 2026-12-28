<?php
require_once 'includes/functions.php';

$pageTitle = 'Annapurna Agro Industries | Nepal\'s No.1 Feed Manufacturing Company';
$pageDescription = 'Trusted by thousands of farmers across Nepal since 2007. Premium quality broiler, layer, cattle & pig feed manufactured in Rupandehi.';
include 'includes/header.php';

$products = getProducts(null, 4);
$productCount = getProducts() ? count(getProducts()) : 0;
?>

<style>
@keyframes heroFloat { 0%,100%{transform:translateY(0) translateX(0)} 25%{transform:translateY(-25px) translateX(15px)} 50%{transform:translateY(-10px) translateX(-20px)} 75%{transform:translateY(-35px) translateX(-10px)} }
@keyframes heroFloatAlt { 0%,100%{transform:translateY(0) translateX(0)} 33%{transform:translateY(-30px) translateX(-15px)} 66%{transform:translateY(-15px) translateX(25px)} }
@keyframes heroFloatSlow { 0%,100%{transform:translate(0,0)} 50%{transform:translate(30px,-40px)} }
@keyframes pulseRing { 0%{transform:scale(.8);opacity:.5} 100%{transform:scale(1.6);opacity:0} }
@keyframes heroGrad { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
@keyframes glowPulse { 0%,100%{opacity:.3} 50%{opacity:.8} }
@keyframes twinkle { 0%,100%{opacity:.2;transform:scale(.8)} 50%{opacity:1;transform:scale(1.2)} }
@keyframes driftDown { 0%{transform:translateY(-20px);opacity:0} 10%{opacity:1} 90%{opacity:1} 100%{transform:translateY(20px);opacity:0} }

.hero-bg {
    background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 25%, #3d8b6e 50%, #1a4d2e 75%, #2d6a4f 100%);
    background-size: 400% 400%;
    animation: heroGrad 14s ease infinite;
    position: relative;
}
.dark .hero-bg {
    background: linear-gradient(135deg, #070f0b 0%, #0E241B 25%, #14352a 50%, #0a2e1a 75%, #070f0b 100%);
    background-size: 400% 400%;
    animation: heroGrad 18s ease infinite;
}

/* Floating shapes */
.h-float { animation: heroFloat 8s ease-in-out infinite; }
.h-float2 { animation: heroFloatAlt 11s ease-in-out infinite; }
.h-float3 { animation: heroFloatSlow 14s ease-in-out infinite; }
.h-pulse-ring { animation: pulseRing 2.5s cubic-bezier(.215,.61,.355,1) infinite; }
.h-glow { animation: glowPulse 3s ease-in-out infinite; }
.h-twinkle { animation: twinkle 4s ease-in-out infinite; }

/* Glowing dots */
.glow-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #52b788; box-shadow: 0 0 8px #52b788, 0 0 16px rgba(82,183,136,.4);
}
.glow-dot-sm {
    width: 4px; height: 4px; border-radius: 50%;
    background: #74c69d; box-shadow: 0 0 6px #74c69d, 0 0 12px rgba(116,198,157,.3);
}
.dark .glow-dot {
    background: #40916c; box-shadow: 0 0 8px #40916c, 0 0 20px rgba(64,145,108,.5);
}
.dark .glow-dot-sm {
    background: #52b788; box-shadow: 0 0 6px #52b788, 0 0 14px rgba(82,183,136,.4);
}

/* Content text */
.hero-title { color: #ffffff; text-shadow: 0 2px 20px rgba(0,0,0,.2); }
.dark .hero-title { color: #ffffff; text-shadow: 0 0 40px rgba(82,183,136,.15); }
.hero-subtitle { color: #b7e4c7; }
.dark .hero-subtitle { color: #7dd87d; }
.hero-sub { color: rgba(255,255,255,.85); }
.dark .hero-sub { color: rgba(255,255,255,.7); }
.hero-badge { background: rgba(255,255,255,.12); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,.2); color: #fff; }
.dark .hero-badge { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.12); color: rgba(255,255,255,.9); }

/* Geometric shapes colors */
.h-circle { border-color: rgba(255,255,255,.1); }
.h-cross { stroke: rgba(255,255,255,.1); }
.h-diamond { border-color: rgba(255,255,255,.08); }
.h-tri { stroke: rgba(255,255,255,.08); }
.h-hex { stroke: rgba(255,255,255,.06); }
.h-pulse-border { border-color: rgba(255,255,255,.15); }
.dark .h-circle { border-color: rgba(255,255,255,.06); }
.dark .h-cross { stroke: rgba(255,255,255,.06); }
.dark .h-diamond { border-color: rgba(255,255,255,.05); }
.dark .h-tri { stroke: rgba(255,255,255,.05); }
.dark .h-hex { stroke: rgba(255,255,255,.04); }
.dark .h-pulse-border { border-color: rgba(82,183,136,.1); }

/* Subtle overlay */
.hero-overlay { background: radial-gradient(ellipse at center, transparent 40%, rgba(0,0,0,.12) 100%); }
.dark .hero-overlay { background: radial-gradient(ellipse at center, transparent 30%, rgba(0,0,0,.3) 100%); }

/* Scroll indicator */
.scroll-ring { border-color: rgba(255,255,255,.35); }
.scroll-dot { background: rgba(255,255,255,.55); animation: heroFloat 1.5s ease-in-out infinite; }
.dark .scroll-ring { border-color: rgba(255,255,255,.2); }
.dark .scroll-dot { background: rgba(255,255,255,.35); }

/* Buttons */
.btn-primary-hero {
    background: rgba(82,183,136,.85); color: #fff;
    box-shadow: 0 4px 20px rgba(82,183,136,.3);
}
.btn-primary-hero:hover {
    background: #52b788;
    box-shadow: 0 8px 30px rgba(82,183,136,.4);
    transform: translateY(-2px);
}
.btn-outline-hero {
    border-color: rgba(255,255,255,.35); color: #fff;
    backdrop-filter: blur(4px);
}
.btn-outline-hero:hover {
    border-color: rgba(255,255,255,.6);
    background: rgba(255,255,255,.08);
    transform: translateY(-2px);
}
.dark .btn-primary-hero {
    background: rgba(82,183,136,.3); border-color: rgba(82,183,136,.4);
    box-shadow: 0 4px 20px rgba(82,183,136,.15);
}
.dark .btn-primary-hero:hover {
    background: rgba(82,183,136,.45);
    box-shadow: 0 8px 30px rgba(82,183,136,.25);
}
.dark .btn-outline-hero {
    border-color: rgba(255,255,255,.2);
}
.dark .btn-outline-hero:hover {
    border-color: rgba(255,255,255,.35);
    background: rgba(255,255,255,.05);
}
</style>

<!-- ================= HERO ================= -->
<section class="relative min-h-[640px] flex items-center justify-center overflow-hidden hero-bg">

    <!-- Glowing Dots Grid -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <!-- Animated glowing dots -->
        <div class="h-float absolute top-[10%] left-[8%] md:left-[15%]">
            <div class="glow-dot h-glow"></div>
        </div>
        <div class="h-float2 absolute top-[20%] right-[12%] md:right-[18%]">
            <div class="glow-dot-sm h-twinkle" style="animation-delay:.5s"></div>
        </div>
        <div class="h-float3 absolute top-[40%] left-[5%] md:left-[10%]">
            <div class="glow-dot h-glow" style="animation-delay:1s"></div>
        </div>
        <div class="h-float absolute top-[55%] right-[8%] md:right-[12%]">
            <div class="glow-dot-sm h-twinkle" style="animation-delay:1.5s"></div>
        </div>
        <div class="h-float2 absolute bottom-[15%] left-[20%] md:left-[25%]">
            <div class="glow-dot h-glow" style="animation-delay:.8s"></div>
        </div>
        <div class="h-float3 absolute bottom-[25%] right-[5%] md:right-[10%]">
            <div class="glow-dot-sm h-twinkle" style="animation-delay:2s"></div>
        </div>
        <div class="h-float absolute top-[70%] left-[45%]">
            <div class="glow-dot h-glow" style="animation-delay:1.2s"></div>
        </div>
        <div class="h-float2 absolute top-[15%] left-[40%]">
            <div class="glow-dot-sm h-twinkle" style="animation-delay:2.5s"></div>
        </div>
        <div class="h-float3 absolute bottom-[35%] left-[8%] md:left-[12%]">
            <div class="glow-dot h-glow" style="animation-delay:.3s"></div>
        </div>
        <div class="h-float absolute top-[30%] right-[25%] md:right-[30%]">
            <div class="glow-dot-sm h-twinkle" style="animation-delay:1.8s"></div>
        </div>
        <div class="h-float2 absolute top-[8%] left-[55%]">
            <div class="glow-dot h-glow" style="animation-delay:2.2s"></div>
        </div>
        <div class="h-float3 absolute bottom-[10%] right-[30%]">
            <div class="glow-dot-sm h-twinkle" style="animation-delay:.7s"></div>
        </div>
    </div>

    <!-- Floating Geometric Shapes -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="h-float absolute top-[5%] left-[3%] md:left-[8%] w-24 md:w-40 h-24 md:h-40 rounded-full border h-circle"></div>
        <div class="h-float2 absolute top-[18%] right-[5%] md:right-[12%] w-16 md:w-28 h-16 md:h-28 rounded-full border h-circle" style="animation-delay:1s"></div>
        <div class="h-float3 absolute bottom-[25%] left-[15%] md:left-[20%] w-12 md:w-20 h-12 md:h-20 rounded-full border h-circle" style="animation-delay:2s"></div>

        <!-- Cross -->
        <div class="h-float2 absolute top-[12%] right-[15%] md:right-[20%] opacity-50">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none"><path d="M20 0v40M0 20h40" class="h-cross" stroke-width="2.5"/></svg>
        </div>
        <div class="h-float absolute bottom-[30%] right-[20%] md:right-[25%] opacity-40">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"><path d="M15 0v30M0 15h30" class="h-cross" stroke-width="2"/></svg>
        </div>

        <!-- Diamond -->
        <div class="h-float3 absolute top-[35%] right-[8%] md:right-[10%] w-6 md:w-10 h-6 md:h-10 border-2 h-diamond rotate-45"></div>
        <div class="h-float absolute bottom-[20%] left-[8%] w-4 md:w-8 h-4 md:h-8 border-2 h-diamond rotate-45" style="animation-delay:1.5s"></div>

        <!-- Triangle -->
        <div class="h-float2 absolute top-[50%] left-[12%] md:left-[18%] opacity-40">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><path class="h-tri" d="M16 0l16 32H0z" stroke-width="1.5"/></svg>
        </div>

        <!-- Hexagon -->
        <div class="h-float3 absolute top-[55%] right-[15%] md:right-[18%] opacity-40">
            <svg width="60" height="60" viewBox="0 0 60 60"><polygon points="30,0 55,15 55,45 30,60 5,45 5,15" class="h-hex" stroke-width="1.5" fill="none"/></svg>
        </div>

        <!-- Large background circle -->
        <div class="h-float2 absolute -bottom-20 -right-20 w-60 md:w-80 h-60 md:h-80 rounded-full border h-circle opacity-30"></div>
        <div class="h-float3 absolute -top-10 -left-10 w-40 md:w-56 h-40 md:h-56 rounded-full border h-circle opacity-20"></div>

        <!-- Pulse Rings -->
        <div class="absolute top-[30%] right-[35%] md:right-[40%]">
            <div class="h-pulse-ring absolute inset-0 w-12 h-12 md:w-16 md:h-16 rounded-full border h-pulse-border"></div>
            <div class="h-pulse-ring absolute inset-0 w-12 h-12 md:w-16 md:h-16 rounded-full border h-pulse-border" style="animation-delay:.8s"></div>
            <div class="h-pulse-ring absolute inset-0 w-12 h-12 md:w-16 md:h-16 rounded-full border h-pulse-border" style="animation-delay:1.6s"></div>
        </div>
    </div>

    <!-- Radial overlay -->
    <div class="absolute inset-0 hero-overlay"></div>

    <!-- Hero Content -->
    <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 backdrop-blur-md text-sm font-medium px-5 py-2 rounded-full mb-8 hero-badge" data-aos="fade-down" data-aos-delay="100">
            <span class="w-2 h-2 bg-[#52b788] rounded-full animate-pulse"></span>
            Since 2007 · Rupandehi, Nepal
        </div>

        <!-- Main Heading -->
        <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight leading-[1.1] mb-6 hero-title" data-aos="fade-up" data-aos-delay="200">
            Nepal's No.1 Feed
            <span class="block mt-1 hero-subtitle">
                Manufacturing Company
            </span>
        </h1>

        <!-- Subtext -->
        <p class="text-base sm:text-lg max-w-2xl mx-auto mb-10 leading-relaxed hero-sub" data-aos="fade-up" data-aos-delay="300">
            Trusted by thousands of farmers across Nepal since 2007. Premium quality feed for broilers, layers, cattle and pigs — manufactured with innovation and care.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="400">
            <a href="products.php" class="group inline-flex items-center gap-2 btn-primary-hero font-semibold px-8 py-4 rounded-full transition-all duration-300 text-white">
                View Products
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="contact.php" class="inline-flex items-center gap-2 border-2 btn-outline-hero font-semibold px-8 py-4 rounded-full transition-all duration-300">
                Contact Us
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 scroll-ring rounded-full flex items-start justify-center p-1.5">
            <div class="w-1 h-2 scroll-dot rounded-full"></div>
        </div>
    </div>
</section>
<!-- ================= STATS ================= -->
<section class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6" data-aos="fade-up">
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-extrabold text-primary dark:text-accent tracking-tight counter" data-target="15">0</div>
                <p class="text-sm text-gray-400 dark:text-gray-500 font-medium mt-1">Years Experience</p>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-extrabold text-primary dark:text-accent tracking-tight counter" data-target="10000">0</div>
                <p class="text-sm text-gray-400 dark:text-gray-500 font-medium mt-1">Farmers Served</p>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-extrabold text-primary dark:text-accent tracking-tight counter" data-target="4">0</div>
                <p class="text-sm text-gray-400 dark:text-gray-500 font-medium mt-1">Product Categories</p>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-extrabold text-primary dark:text-accent tracking-tight counter" data-target="3">0</div>
                <p class="text-sm text-gray-400 dark:text-gray-500 font-medium mt-1">Sister Companies</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= ABOUT ================= -->
<?php
$aboutData = null;
try {
    $aboutStmt = $pdo->query("SELECT * FROM about_section WHERE id = 1");
    $aboutData = $aboutStmt->fetch();
} catch (Exception $e) {}
?>
<section class="py-16 md:py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div data-aos="fade-right">
                <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">About Us</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-4 mb-6 tracking-tight"><?= htmlspecialchars($aboutData['title'] ?? 'A Legacy of Quality in Animal Nutrition') ?></h2>
                <p class="text-gray-500 dark:text-gray-400 leading-relaxed mb-4">
                    <?= nl2br(htmlspecialchars($aboutData['about_content'] ?? '')) ?>
                </p>
                <a href="about.php" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-light text-white font-semibold px-7 py-3 rounded-full transition-all duration-300 hover:shadow-lg hover:shadow-primary/25 hover:-translate-y-0.5">
                    Learn More About Us
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div data-aos="fade-left">
                <div class="relative rounded-2xl overflow-hidden <?= $aboutData && $aboutData['image'] && file_exists('assets/images/about/' . $aboutData['image']) ? '' : 'bg-accent-bg dark:bg-gray-800 aspect-[5/4] flex items-center justify-center border-2 border-dashed border-primary/20 dark:border-gray-700' ?>">
                    <?php if ($aboutData && $aboutData['image'] && file_exists('assets/images/about/' . $aboutData['image'])): ?>
                        <img src="assets/images/about/<?= htmlspecialchars($aboutData['image']) ?>" alt="<?= htmlspecialchars($aboutData['title'] ?? 'About Annapurna Agro') ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="text-center">
                            <svg class="w-16 h-16 mx-auto text-primary/30 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                            <span class="text-sm text-primary/50 dark:text-gray-500 font-medium">Factory / Product Image</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PRODUCTS ================= -->
<section class="py-16 md:py-24 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">Our Products</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-4 mb-3 tracking-tight">Premium Quality Feed</h2>
            <?php if ($productCount > 0): ?>
                <p class="text-gray-400 dark:text-gray-500">We offer <strong class="text-primary dark:text-accent"><?= $productCount ?></strong> feed products crafted with the finest ingredients</p>
            <?php else: ?>
                <p class="text-gray-400 dark:text-gray-500">Crafted with the finest ingredients for optimal animal health and productivity</p>
            <?php endif; ?>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Broiler -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-7 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl hover:border-transparent hover:-translate-y-2 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="0">
                <div class="w-16 h-16 bg-primary/5 group-hover:bg-primary/10 rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 2C8 6 4 10 4 14c0 4 3.5 7 8 7s8-3 8-7c0-4-4-8-8-12z"/><path d="M4 14c0 4 3.5 7 8 7"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Broiler Feed</h3>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed mb-5 flex-grow min-h-[60px]">Scientifically formulated feed for faster growth rates, better feed conversion ratio, and healthier broiler chickens.</p>
                <a href="products.php?category=broiler" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent group-hover:gap-3 transition-all">View Products <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>

            <!-- Layer -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-7 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl hover:border-transparent hover:-translate-y-2 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-primary/5 group-hover:bg-primary/10 rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 12V5l7-3 7 3v7"/><path d="M3 17v4h18v-4"/><circle cx="12" cy="11" r="2"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Layer Feed</h3>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed mb-5 flex-grow min-h-[60px]">Specially designed for maximum egg production with balanced nutrition for strong shells and vibrant yolks.</p>
                <a href="products.php?category=layer" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent group-hover:gap-3 transition-all">View Products <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>

            <!-- Cattle -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-7 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl hover:border-transparent hover:-translate-y-2 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-primary/5 group-hover:bg-primary/10 rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M3 14c0-2 1-3 3-3s3 1 3 3"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Cattle Feed</h3>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed mb-5 flex-grow min-h-[60px]">Premium cattle feed blend for improved milk production, better health, and optimal growth of livestock.</p>
                <a href="products.php?category=cattle" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent group-hover:gap-3 transition-all">View Products <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>

            <!-- Pig -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-7 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl hover:border-transparent hover:-translate-y-2 transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-primary/5 group-hover:bg-primary/10 rounded-2xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="10" ry="3"/><path d="M4 5v9.5c0 2.5 3.5 4.5 8 5 4.5-.5 8-2.5 8-5V5"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Pig Feed</h3>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed mb-5 flex-grow min-h-[60px]">Complete nutritional formula for healthy pig growth, proper digestion, and optimal weight management.</p>
                <a href="products.php?category=pig" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-accent group-hover:gap-3 transition-all">View Products <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>
        </div>
    </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="py-16 md:py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">Why Choose Us</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-4 mb-3 tracking-tight">What Sets Us Apart</h2>
            <p class="text-gray-400 dark:text-gray-500">Over 15 years of serving farmers with trust and quality</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <?php
            $features = [
                ['icon' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>', 'title' => 'Expert Guidance', 'desc' => 'Experienced nutritionists & veterinarians provide free farming advice.'],
                ['icon' => '<path d="M9 12l2 2 4-4"/><rect x="2" y="4" width="20" height="16" rx="2"/>', 'title' => 'Quality Products', 'desc' => 'Every batch undergoes strict quality control testing.'],
                ['icon' => '<path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>', 'title' => 'Technical Support', 'desc' => 'Dedicated team for farm visits, health guidance, and problem solving.'],
                ['icon' => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>', 'title' => 'Innovative Solutions', 'desc' => 'Continuously researching and developing new formulations.'],
                ['icon' => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/>', 'title' => 'Trusted By Farmers', 'desc' => '10,000+ farmers across Nepal trust our feed daily.'],
            ];
            ?>
            <?php foreach ($features as $i => $f): ?>
            <div class="text-center p-5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="w-14 h-14 bg-primary/5 dark:bg-primary/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><?= $f['icon'] ?></svg>
                </div>
                <h4 class="text-sm font-bold text-gray-900 dark:text-white mb-2"><?= $f['title'] ?></h4>
                <p class="text-xs text-gray-400 dark:text-gray-500 leading-relaxed"><?= $f['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= BRANDS ================= -->
<section class="py-12 bg-gray-50 dark:bg-gray-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-center text-xs font-bold uppercase tracking-[3px] text-gray-300 dark:text-gray-600 mb-8">Our Trusted Brands</h3>
        <div class="swiper brands-swiper">
            <div class="swiper-wrapper">
                <?php
                $brands = ['Urber', 'Annapurna Premium', 'Dhaulagiri', 'Machhapuchhre', 'Kopila', 'Annapurna Feed'];
                $dupBrands = array_merge($brands, $brands);
                foreach ($dupBrands as $b): ?>
                <div class="swiper-slide">
                    <span class="text-lg font-bold text-gray-300 dark:text-gray-600 hover:text-primary dark:hover:text-accent transition-colors whitespace-nowrap px-6"><?= $b ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ================= PARTNERS ================= -->
<section class="py-16 md:py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-xs font-bold uppercase tracking-[2px] text-primary bg-primary/5 dark:bg-primary/20 px-4 py-1.5 rounded-full">Our Partners</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mt-4 mb-3 tracking-tight">Sister Companies</h2>
            <p class="text-gray-400 dark:text-gray-500">Growing Nepal's agricultural sector together</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 text-center hover:shadow-lg hover:border-primary/20 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up">
                <div class="w-18 h-18 w-18 h-18 bg-primary/5 dark:bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M2 20h20"/><path d="M5 20V8l4-4 4 4v12"/><path d="M15 20V4l4 4v12"/></svg>
                </div>
                <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Annapurna Agro Industries</h4>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed">Feed manufacturing & distribution — the core business serving thousands of farmers nationwide.</p>
            </div>
            <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 text-center hover:shadow-lg hover:border-primary/20 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-18 h-18 bg-primary/5 dark:bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
                </div>
                <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Traders & Distributors</h4>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed">Wide network of authorized dealers ensuring product availability across all regions.</p>
            </div>
            <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 text-center hover:shadow-lg hover:border-primary/20 hover:-translate-y-1 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-18 h-18 bg-primary/5 dark:bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                </div>
                <h4 class="text-base font-bold text-gray-900 dark:text-white mb-2">Farmer Services</h4>
                <p class="text-sm text-gray-400 dark:text-gray-400 leading-relaxed">Training programs, farm visits, and technical consultations to maximize farmers' success.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="py-16 md:py-20 bg-gradient-to-r from-primary-dark via-primary to-primary-dark relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(82,183,136,0.1)_0%,transparent_70%)]"></div>
    <div class="relative z-10 text-center text-white px-4 max-w-3xl mx-auto" data-aos="zoom-in">
        <h2 class="text-3xl md:text-4xl font-extrabold mb-4 tracking-tight">Get Expert Farming Support Today</h2>
        <p class="text-white/70 text-base sm:text-lg max-w-xl mx-auto">Whether you need product advice, technical guidance, or farming support — our team is ready to help you succeed.</p>
        <a href="contact.php" class="inline-flex items-center gap-2 bg-accent hover:bg-accent-light hover:text-primary-dark text-white font-semibold px-8 py-3.5 rounded-full transition-all duration-300 hover:shadow-xl hover:shadow-accent/30 hover:-translate-y-0.5 mt-8">
            Contact Us
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>

<!-- Counter Animation Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.counter').forEach(el => {
        const target = parseInt(el.dataset.target);
        const observer = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) {
                const dur = 2000;
                const start = performance.now();
                const update = now => {
                    const p = Math.min((now - start) / dur, 1);
                    const eased = 1 - Math.pow(1 - p, 3);
                    const v = Math.floor(eased * target);
                    el.textContent = target >= 1000 ? v.toLocaleString() + '+' : v + '+';
                    if (p < 1) requestAnimationFrame(update);
                };
                requestAnimationFrame(update);
                observer.unobserve(el);
            }
        }, { threshold: 0.3 });
        observer.observe(el);
    });
});

new Swiper('.brands-swiper', {
    loop: true,
    slidesPerView: 'auto',
    spaceBetween: 48,
    speed: 3000,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
    },
    freeMode: { enabled: true, active: true },
    breakpoints: {
        320: { spaceBetween: 24 },
    }
});
</script>

<?php include 'includes/footer.php'; ?>
