<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$s = getAllSettings();
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $phone && $subject && $message) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, phone, email, subject, message, is_read, created_at) VALUES (?,?,?,?,?,0,NOW())");
        $stmt->execute([$name, $phone, $email, $subject, $message]);
        $success = true;
    } else {
        $error = 'Please fill in all required fields.';
    }
}

$pageTitle = 'Contact Us | ' . ($s['company_name'] ?? 'Annapurna Agro Industries');
$pageDescription = 'Get in touch with Annapurna Agro Industries. Factory in Rupandehi, Nepal. Call, email, or send a message — we reply within 24 hours.';
include 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="bg-primary py-16 text-white text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Get In Touch</h1>
            <p class="text-white/70 mt-2 text-lg">We're here to help Nepal's farmers</p>
            <nav class="mt-4 text-sm text-white/50">
                <a href="index.php" class="hover:text-white transition">Home</a>
                <span class="mx-2">/</span>
                <span>Contact Us</span>
            </nav>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-16 bg-accent-bg dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-2xl font-bold dark:text-white mb-2">Contact Information</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Phone -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-12 h-12 bg-primary/10 dark:bg-primary/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Call Us</h3>
                    <a href="tel:<?= $s['phone_1'] ?? '' ?>" class="text-sm font-medium text-primary dark:text-accent hover:underline block"><?= $s['phone_1'] ?? '' ?></a>
                    <a href="tel:<?= $s['phone_2'] ?? '' ?>" class="text-sm font-medium text-primary dark:text-accent hover:underline block"><?= $s['phone_2'] ?? '' ?></a>
                </div>

                <!-- Email -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-primary/10 dark:bg-primary/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Email Us</h3>
                    <a href="mailto:<?= $s['email'] ?? '' ?>" class="text-sm font-medium text-primary dark:text-accent hover:underline block"><?= $s['email'] ?? '' ?></a>
                </div>

                <!-- Address -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-primary/10 dark:bg-primary/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Visit Us</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed"><?= $s['address'] ?? '' ?></p>
                </div>

                <!-- Hours -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-12 h-12 bg-primary/10 dark:bg-primary/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 dark:text-white mb-1">Office Hours</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed"><?= $s['office_hours'] ?? '' ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map + Form Section -->
    <section class="py-16 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-5 lg:gap-0 rounded-2xl overflow-hidden shadow-lg" x-data>
                <!-- LEFT — Map -->
                <div class="relative h-[480px] col-span-3">
                    <iframe src="<?= $s['map_embed_url'] ?? '' ?>" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>

                    <!-- Floating Controls -->
                    <div class="absolute top-4 left-1/2 -translate-x-1/2 bg-white dark:bg-gray-800 rounded-full shadow-xl px-2 py-2 flex gap-2">
                        <a href="<?= $s['map_view_url'] ?? '#' ?>" target="_blank" rel="noopener" class="bg-primary text-white px-5 py-2.5 rounded-full font-medium text-sm flex items-center gap-2 hover:bg-primary-dark transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            View Location
                        </a>
                        <a href="<?= $s['map_directions_url'] ?? '#' ?>" target="_blank" rel="noopener" class="bg-white dark:bg-gray-800 text-primary dark:text-white border-2 border-primary px-5 py-2.5 rounded-full font-medium text-sm flex items-center gap-2 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 11l19-9-9 19-2-8z"/><path d="M13 6l5 5"/></svg>
                            Get Directions
                        </a>
                    </div>

                    <!-- Floating Info Card -->
                    <div class="absolute bottom-4 left-4 bg-white dark:bg-gray-800 rounded-xl shadow-lg px-4 py-3 max-w-xs">
                        <p class="font-bold text-sm text-gray-900 dark:text-white"><?= $s['company_name'] ?? '' ?></p>
                        <p class="text-xs text-gray-400 dark:text-gray-400 mt-0.5"><?= $s['address'] ?? '' ?></p>
                        <span class="inline-flex items-center gap-1.5 mt-2 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                            Open Now
                        </span>
                    </div>

                    <!-- Success Banner -->
                    <?php if ($success): ?>
                    <div class="absolute top-16 right-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 shadow-lg max-w-xs"
                         x-data="{ show: true }"
                         x-show="show"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 -translate-y-3"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-init="setTimeout(() => show = false, 5000)">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>Message sent! We'll contact you soon.</div>
                            <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600 leading-none">&times;</button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- RIGHT — Contact Form -->
                <div class="bg-primary-dark text-white h-full p-8 rounded-r-2xl col-span-2">
                    <h3 class="text-2xl font-bold mb-1">Send a Message</h3>
                    <p class="text-white/50 text-sm mb-6">We reply within 24 hours</p>

                    <?php if ($error): ?>
                    <div class="bg-red-500/20 text-red-200 text-sm font-medium px-4 py-3 rounded-xl mb-4 border border-red-500/30">
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-3.5">
                        <div>
                            <label class="block text-xs font-medium text-white/60 mb-1">Full Name <span class="text-accent">*</span></label>
                            <input type="text" name="name" value="<?= $_POST['name'] ?? '' ?>" required class="w-full bg-white/10 border border-white/20 text-white placeholder-white/50 rounded-xl px-4 py-3 text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-white/60 mb-1">Phone Number <span class="text-accent">*</span></label>
                            <input type="tel" name="phone" value="<?= $_POST['phone'] ?? '' ?>" required class="w-full bg-white/10 border border-white/20 text-white placeholder-white/50 rounded-xl px-4 py-3 text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-white/60 mb-1">Email Address</label>
                            <input type="email" name="email" value="<?= $_POST['email'] ?? '' ?>" class="w-full bg-white/10 border border-white/20 text-white placeholder-white/50 rounded-xl px-4 py-3 text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-white/60 mb-1">Subject <span class="text-accent">*</span></label>
                            <input type="text" name="subject" value="<?= $_POST['subject'] ?? '' ?>" required class="w-full bg-white/10 border border-white/20 text-white placeholder-white/50 rounded-xl px-4 py-3 text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-white/60 mb-1">Message <span class="text-accent">*</span></label>
                            <textarea name="message" rows="4" required class="w-full bg-white/10 border border-white/20 text-white placeholder-white/50 rounded-xl px-4 py-3 text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition resize-none"><?= $_POST['message'] ?? '' ?></textarea>
                        </div>
                        <?php if ($success): ?>
                        <div class="bg-emerald-500/20 text-emerald-200 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-500/30 flex items-start gap-2">
                            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Message sent! We'll contact you soon.</span>
                        </div>
                        <?php endif; ?>
                        <button type="submit" class="w-full bg-accent hover:bg-white text-primary-dark font-bold py-3 rounded-xl transition-all duration-300 text-sm">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions Bar -->
    <section class="py-8 bg-accent-bg dark:bg-green-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="tel:<?= $s['phone_1'] ?? '' ?>" class="inline-flex items-center gap-2.5 bg-primary hover:bg-primary-dark text-white font-semibold px-6 py-3 rounded-xl transition-colors text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Call Now
                </a>
                <a href="https://wa.me/<?= $s['whatsapp'] ?? '' ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors text-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
                <a href="mailto:<?= $s['email'] ?? '' ?>" class="inline-flex items-center gap-2.5 bg-white dark:bg-gray-800 text-primary dark:text-white border-2 border-primary dark:border-gray-600 hover:bg-primary hover:text-white dark:hover:bg-primary dark:hover:text-white font-semibold px-6 py-3 rounded-xl transition-colors text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Email Us
                </a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
