<?php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) redirect('login.php');

$message = '';
$errorMsg = '';

// ── Create chatbot_config table if not exists ──────────────────────────────
$pdo->exec("CREATE TABLE IF NOT EXISTS chatbot_config (
    id INT AUTO_INCREMENT PRIMARY KEY,
    config_key VARCHAR(100) UNIQUE NOT NULL,
    config_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// ── Create chatbot_products table if not exists ────────────────────────────
$pdo->exec("CREATE TABLE IF NOT EXISTS chatbot_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    brand VARCHAR(100),
    weights TEXT COMMENT 'JSON array of available weights e.g. [\"25kg\",\"50kg\"]',
    short_description TEXT,
    full_description TEXT,
    price_info VARCHAR(255) DEFAULT 'Contact us for pricing',
    is_available TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// ── Helper: get chatbot config ─────────────────────────────────────────────
function getChatbotConfig(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT config_value FROM chatbot_config WHERE config_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? $val : $default;
}

function setChatbotConfig(PDO $pdo, string $key, string $value): void {
    $pdo->prepare("INSERT INTO chatbot_config (config_key, config_value)
        VALUES (?, ?) ON DUPLICATE KEY UPDATE config_value = ?, updated_at = NOW()")
        ->execute([$key, $value, $value]);
}

// ── Handle POST actions ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Save general settings
    if ($action === 'save_general') {
        $fields = ['welcome_message', 'closed_days', 'office_hours', 'location_text', 'map_url', 'phone1', 'phone2', 'whatsapp', 'email'];
        foreach ($fields as $f) {
            setChatbotConfig($pdo, $f, sanitize($_POST[$f] ?? ''));
        }
        $message = 'Chatbot settings saved successfully!';
    }

    // Add product
    if ($action === 'add_product') {
        $weights = array_filter(array_map('trim', explode(',', $_POST['weights'] ?? '')));
        $pdo->prepare("INSERT INTO chatbot_products (name, category, brand, weights, short_description, full_description, price_info, is_available, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([
                sanitize($_POST['name']),
                sanitize($_POST['category']),
                sanitize($_POST['brand']),
                json_encode(array_values($weights)),
                sanitize($_POST['short_description']),
                sanitize($_POST['full_description']),
                sanitize($_POST['price_info'] ?: 'Contact us for pricing'),
                isset($_POST['is_available']) ? 1 : 0,
                (int)($_POST['sort_order'] ?? 0),
            ]);
        $message = 'Product added to chatbot.';
    }

    // Edit product
    if ($action === 'edit_product' && !empty($_POST['id'])) {
        $weights = array_filter(array_map('trim', explode(',', $_POST['weights'] ?? '')));
        $pdo->prepare("UPDATE chatbot_products SET name=?, category=?, brand=?, weights=?, short_description=?, full_description=?, price_info=?, is_available=?, sort_order=? WHERE id=?")
            ->execute([
                sanitize($_POST['name']),
                sanitize($_POST['category']),
                sanitize($_POST['brand']),
                json_encode(array_values($weights)),
                sanitize($_POST['short_description']),
                sanitize($_POST['full_description']),
                sanitize($_POST['price_info'] ?: 'Contact us for pricing'),
                isset($_POST['is_available']) ? 1 : 0,
                (int)($_POST['sort_order'] ?? 0),
                (int)$_POST['id'],
            ]);
        $message = 'Product updated successfully.';
    }

    // Toggle availability
    if ($action === 'toggle_availability' && !empty($_POST['id'])) {
        $pdo->prepare("UPDATE chatbot_products SET is_available = NOT is_available WHERE id = ?")
            ->execute([(int)$_POST['id']]);
        header('Location: chatbot.php?tab=products');
        exit;
    }

    // Delete product
    if ($action === 'delete_product' && !empty($_POST['id'])) {
        $pdo->prepare("DELETE FROM chatbot_products WHERE id = ?")->execute([(int)$_POST['id']]);
        $message = 'Product deleted.';
    }
}

// ── Load data ──────────────────────────────────────────────────────────────
$cfg = [
    'welcome_message' => getChatbotConfig($pdo, 'welcome_message', "Namaste! I'm the Annapurna Agro Assistant!\nHow can I help you today?\nYou can ask me about our products, location, office hours, prices, or anything else!"),
    'closed_days'     => getChatbotConfig($pdo, 'closed_days', 'Saturday'),
    'office_hours'    => getChatbotConfig($pdo, 'office_hours', 'Sunday to Friday, 9:00 AM to 5:00 PM'),
    'location_text'   => getChatbotConfig($pdo, 'location_text', 'Madhawaliya VDC-8, Rupandehi, Nepal'),
    'map_url'         => getChatbotConfig($pdo, 'map_url', ''),
    'phone1'          => getChatbotConfig($pdo, 'phone1', ''),
    'phone2'          => getChatbotConfig($pdo, 'phone2', ''),
    'whatsapp'        => getChatbotConfig($pdo, 'whatsapp', ''),
    'email'           => getChatbotConfig($pdo, 'email', ''),
];

$products   = $pdo->query("SELECT * FROM chatbot_products ORDER BY sort_order ASC, name ASC")->fetchAll();
$editProduct = null;
if (isset($_GET['edit_product'])) {
    $stmt = $pdo->prepare("SELECT * FROM chatbot_products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit_product']]);
    $editProduct = $stmt->fetch();
}

$activeTab = $_GET['tab'] ?? 'general';
$currentPage = 'chatbot';
include __DIR__ . '/includes/sidebar.php';
?>

<?php if ($message): ?>
<div x-data="{ show: true }" x-show="show" x-transition
     class="mb-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium px-4 py-3 rounded-xl border border-emerald-100 dark:border-emerald-800 flex items-center justify-between">
    <span><?= htmlspecialchars($message) ?></span>
    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">&times;</button>
</div>
<?php endif; ?>

<!-- PAGE HEADER -->
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold dark:text-white">Chatbot Manager</h2>
        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Configure chatbot messages, products, and availability</p>
    </div>
    <a href="../index.php" target="_blank"
       class="inline-flex items-center gap-1.5 text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-primary hover:text-white font-medium px-3 py-1.5 rounded-lg transition">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        Preview Site
    </a>
</div>

<!-- TABS -->
<div class="flex gap-1 mb-5 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl w-fit">
    <?php
    $tabs = [
        'general'  => ['icon' => '<path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/>', 'label' => 'General'],
        'products' => ['icon' => '<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>', 'label' => 'Products'],
        'preview'  => ['icon' => '<path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>', 'label' => 'Preview'],
    ];
    foreach ($tabs as $key => $tab): ?>
    <a href="?tab=<?= $key ?>"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-all <?= $activeTab === $key ? 'bg-white dark:bg-gray-700 text-primary dark:text-accent shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' ?>">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><?= $tab['icon'] ?></svg>
        <?= $tab['label'] ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════ -->
<!-- TAB: GENERAL -->
<!-- ══════════════════════════════════════════════════════════════════════════ -->
<?php if ($activeTab === 'general'): ?>
<form method="POST" class="space-y-5">
    <input type="hidden" name="action" value="save_general">

    <!-- Welcome Message -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold dark:text-white">Welcome Message</h3>
        </div>
        <p class="text-xs text-gray-400 dark:text-gray-500 mb-3">This is the first message users see when they open the chatbot. Use \n for new lines.</p>
        <textarea name="welcome_message" rows="5"
                  class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition font-mono"><?= htmlspecialchars($cfg['welcome_message']) ?></textarea>
    </div>

    <!-- Office Hours & Closed Days -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold dark:text-white">Office Hours & Availability</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Office Hours</label>
                <input type="text" name="office_hours" value="<?= htmlspecialchars($cfg['office_hours']) ?>"
                       placeholder="e.g. Sunday to Friday, 9:00 AM to 5:00 PM"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Closed Days</label>
                <input type="text" name="closed_days" value="<?= htmlspecialchars($cfg['closed_days']) ?>"
                       placeholder="e.g. Saturday, Public Holidays"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Shown when users ask about closing days</p>
            </div>
        </div>
    </div>

    <!-- Location & Map -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold dark:text-white">Location Details</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Full Address</label>
                <input type="text" name="location_text" value="<?= htmlspecialchars($cfg['location_text']) ?>"
                       placeholder="e.g. Madhawaliya VDC-8, Rupandehi, Nepal"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Google Maps URL</label>
                <input type="text" name="map_url" value="<?= htmlspecialchars($cfg['map_url']) ?>"
                       placeholder="https://www.google.com/maps?q=..."
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
    </div>

    <!-- Contact Details -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold dark:text-white">Contact Details (shown in chatbot responses)</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Phone 1</label>
                <input type="text" name="phone1" value="<?= htmlspecialchars($cfg['phone1']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Phone 2</label>
                <input type="text" name="phone2" value="<?= htmlspecialchars($cfg['phone2']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">WhatsApp (numbers only)</label>
                <input type="text" name="whatsapp" value="<?= htmlspecialchars($cfg['whatsapp']) ?>"
                       placeholder="977715438002"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Email</label>
                <input type="text" name="email" value="<?= htmlspecialchars($cfg['email']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-8 py-3 rounded-xl transition-colors shadow-lg shadow-primary/20">
            Save All Settings
        </button>
    </div>
</form>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════════════════════════════ -->
<!-- TAB: PRODUCTS -->
<!-- ══════════════════════════════════════════════════════════════════════════ -->
<?php if ($activeTab === 'products'): ?>

<?php if ($editProduct): ?>
<!-- ── EDIT PRODUCT FORM ── -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6 mb-6">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-base font-bold dark:text-white">Edit Product — <?= htmlspecialchars($editProduct['name']) ?></h3>
        <a href="?tab=products" class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 font-medium px-3 py-1.5 rounded-lg transition">&larr; Back</a>
    </div>
    <form method="POST" class="space-y-5">
        <input type="hidden" name="action" value="edit_product">
        <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Product Name *</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($editProduct['name']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Brand</label>
                <input type="text" name="brand" value="<?= htmlspecialchars($editProduct['brand']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Category</label>
                <select name="category" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    <?php foreach (['broiler','layer','cattle','pig','other'] as $cat): ?>
                    <option value="<?= $cat ?>" <?= $editProduct['category'] === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?> Feed</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Available Weights</label>
                <input type="text" name="weights" value="<?= htmlspecialchars(implode(', ', json_decode($editProduct['weights'] ?? '[]', true) ?: [])) ?>"
                       placeholder="e.g. 25kg, 50kg, 100kg"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Separate with commas</p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Price Info</label>
                <input type="text" name="price_info" value="<?= htmlspecialchars($editProduct['price_info']) ?>"
                       placeholder="e.g. Contact us for pricing"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" value="<?= (int)$editProduct['sort_order'] ?>" min="0"
                       class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Short Description</label>
            <input type="text" name="short_description" value="<?= htmlspecialchars($editProduct['short_description']) ?>"
                   class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Full Description (shown in chatbot)</label>
            <textarea name="full_description" rows="5"
                      class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"><?= htmlspecialchars($editProduct['full_description']) ?></textarea>
        </div>
        <div class="flex items-center gap-3 pt-3 border-t border-gray-50 dark:border-gray-700">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_available" <?= $editProduct['is_available'] ? 'checked' : '' ?>
                       class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Product is Available</span>
            </label>
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">Update Product</button>
            <a href="?tab=products" class="text-xs text-gray-400 hover:text-gray-600 dark:text-gray-500 transition">Cancel</a>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- ── PRODUCTS LIST ── -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700" x-data="{ openModal: false }">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-700">
        <div>
            <h3 class="text-base font-bold dark:text-white">Chatbot Products (<?= count($products) ?>)</h3>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">These appear as chatbot responses when users ask about products</p>
        </div>
        <button type="button" @click="openModal = true"
                class="bg-primary hover:bg-primary-dark text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">
            + Add Product
        </button>
    </div>

    <?php if (empty($products)): ?>
        <div class="text-center py-14">
            <svg class="w-14 h-14 mx-auto text-gray-200 dark:text-gray-700 mb-3" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="text-sm text-gray-400 dark:text-gray-500 font-medium">No chatbot products yet.</p>
            <p class="text-xs text-gray-300 dark:text-gray-600 mt-1">Add your first product to show in the chatbot.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-50 dark:border-gray-700 text-left text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3">Product</th>
                        <th class="px-5 py-3 hidden sm:table-cell">Category</th>
                        <th class="px-5 py-3 hidden md:table-cell">Weights</th>
                        <th class="px-5 py-3 hidden lg:table-cell">Price Info</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    <?php foreach ($products as $p):
                        $weights = json_decode($p['weights'] ?? '[]', true) ?: [];
                    ?>
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-5 py-3">
                            <p class="font-medium dark:text-gray-200"><?= sanitize($p['name']) ?></p>
                            <?php if ($p['brand']): ?>
                            <p class="text-xs text-gray-400 dark:text-gray-500"><?= sanitize($p['brand']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 hidden sm:table-cell">
                            <?php
                            $catColors = [
                                'broiler' => 'bg-orange-50 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400',
                                'layer'   => 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400',
                                'cattle'  => 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400',
                                'pig'     => 'bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-400',
                                'other'   => 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400',
                            ];
                            ?>
                            <span class="inline-flex <?= $catColors[$p['category']] ?? $catColors['other'] ?> text-[10px] font-bold px-2 py-0.5 rounded-full">
                                <?= ucfirst(sanitize($p['category'])) ?> Feed
                            </span>
                        </td>
                        <td class="px-5 py-3 hidden md:table-cell">
                            <?php if ($weights): ?>
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach ($weights as $w): ?>
                                    <span class="inline-flex bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-[10px] font-semibold px-1.5 py-0.5 rounded">
                                        <?= sanitize($w) ?>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-300 dark:text-gray-600 text-xs">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 hidden lg:table-cell text-xs text-gray-400 dark:text-gray-500">
                            <?= sanitize($p['price_info']) ?>
                        </td>
                        <td class="px-5 py-3">
                            <form method="POST">
                                <input type="hidden" name="action" value="toggle_availability">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full transition cursor-pointer
                                    <?= $p['is_available']
                                        ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400'
                                        : 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 hover:text-emerald-600 dark:hover:text-emerald-400' ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $p['is_available'] ? 'bg-emerald-500' : 'bg-red-500' ?>"></span>
                                    <?= $p['is_available'] ? 'Available' : 'Unavailable' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-1.5">
                                <a href="?tab=products&edit_product=<?= $p['id'] ?>"
                                   class="text-xs bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white font-medium px-3 py-1 rounded-md transition">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete this product from chatbot?')">
                                    <input type="hidden" name="action" value="delete_product">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="text-xs text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium px-3 py-1 rounded-md transition">Del</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- ADD PRODUCT MODAL -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/40" @click="openModal = false"></div>
        <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-2xl bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 max-h-[90vh] overflow-y-auto"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-base dark:text-white">Add Chatbot Product</h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="add_product">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Product Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Annapurna Broiler Starter"
                               class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Brand</label>
                        <input type="text" name="brand" placeholder="e.g. Annapurna"
                               class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Category</label>
                        <select name="category" class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                            <option value="broiler">Broiler Feed</option>
                            <option value="layer">Layer Feed</option>
                            <option value="cattle">Cattle Feed</option>
                            <option value="pig">Pig Feed</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Available Weights</label>
                        <input type="text" name="weights" placeholder="e.g. 25kg, 50kg, 100kg"
                               class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Separate with commas</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Price Info</label>
                        <input type="text" name="price_info" placeholder="Contact us for pricing"
                               class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="0" min="0"
                               class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Short Description</label>
                    <input type="text" name="short_description" placeholder="One-line summary"
                           class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Full Description (shown in chatbot responses)</label>
                    <textarea name="full_description" rows="4" placeholder="Full details, features, benefits..."
                              class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-lg text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_available" checked class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary/25">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Product is Currently Available</span>
                </label>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                    Add Product
                </button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════════════════════════════ -->
<!-- TAB: PREVIEW -->
<!-- ══════════════════════════════════════════════════════════════════════════ -->
<?php if ($activeTab === 'preview'): ?>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    <!-- Config Summary -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6 space-y-4">
        <h3 class="text-sm font-bold dark:text-white mb-4">Current Chatbot Configuration</h3>

        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Welcome Message</p>
            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line"><?= htmlspecialchars($cfg['welcome_message']) ?></p>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Office Hours</p>
                <p class="text-xs text-gray-700 dark:text-gray-300"><?= htmlspecialchars($cfg['office_hours'] ?: '—') ?></p>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Closed Days</p>
                <p class="text-xs text-gray-700 dark:text-gray-300"><?= htmlspecialchars($cfg['closed_days'] ?: '—') ?></p>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Location</p>
                <p class="text-xs text-gray-700 dark:text-gray-300"><?= htmlspecialchars($cfg['location_text'] ?: '—') ?></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Phone 1</p>
                <p class="text-xs text-gray-700 dark:text-gray-300"><?= htmlspecialchars($cfg['phone1'] ?: '—') ?></p>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                <p class="text-xs text-gray-700 dark:text-gray-300"><?= htmlspecialchars($cfg['email'] ?: '—') ?></p>
            </div>
        </div>
    </div>

    <!-- Products Summary -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-50 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold dark:text-white">Products in Chatbot</h3>
            <div class="flex items-center gap-2 text-xs">
                <span class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 font-bold px-2 py-0.5 rounded-full">
                    <?= count(array_filter($products, fn($p) => $p['is_available'])) ?> Available
                </span>
                <span class="bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 font-bold px-2 py-0.5 rounded-full">
                    <?= count(array_filter($products, fn($p) => !$p['is_available'])) ?> Unavailable
                </span>
            </div>
        </div>
        <?php if (empty($products)): ?>
            <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-8">No products configured yet.</p>
        <?php else: ?>
            <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                <?php foreach ($products as $p):
                    $weights = json_decode($p['weights'] ?? '[]', true) ?: [];
                ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-lg gap-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full flex-shrink-0 <?= $p['is_available'] ? 'bg-emerald-500' : 'bg-red-400' ?>"></span>
                            <p class="text-xs font-semibold dark:text-gray-200 truncate"><?= sanitize($p['name']) ?></p>
                        </div>
                        <?php if ($weights): ?>
                        <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-0.5 ml-4">Weights: <?= implode(', ', array_map('sanitize', $weights)) ?></p>
                        <?php endif; ?>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0 <?= $p['is_available'] ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400' : 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400' ?>">
                        <?= $p['is_available'] ? 'Available' : 'Unavailable' ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Integration Guide -->
<div class="mt-5 bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800/40 rounded-xl p-5">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300 mb-2">Connect Chatbot to This Admin Page</p>
            <p class="text-xs text-amber-700 dark:text-amber-400 mb-3">Update your chatbot widget to pull data from the database. Replace the PHP data section in your chatbot include file with:</p>
            <pre class="bg-amber-100 dark:bg-amber-900/40 text-amber-900 dark:text-amber-200 text-xs p-3 rounded-lg overflow-x-auto font-mono"><?= htmlspecialchars(
'// In your chatbot include file, replace the $chatbotProducts array with:
$chatbotProducts = $pdo->query(
    "SELECT * FROM chatbot_products ORDER BY sort_order ASC, name ASC"
)->fetchAll(PDO::FETCH_ASSOC);

// And replace individual config values like:
$chatbotConfig = [];
$rows = $pdo->query("SELECT config_key, config_value FROM chatbot_config")->fetchAll();
foreach ($rows as $row) {
    $chatbotConfig[$row[\'config_key\']] = $row[\'config_value\'];
}
// Then use $chatbotConfig[\'office_hours\'], $chatbotConfig[\'closed_days\'], etc.'
) ?></pre>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
