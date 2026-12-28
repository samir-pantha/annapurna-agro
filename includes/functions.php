<?php
// Annapurna Agro Industries - Helper Functions

require_once __DIR__ . '/db.php';

/**
 * Get products with optional category filter and limit
 */
function getProducts(?string $category = null, ?int $limit = null): array {
    global $pdo;

    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($category !== null) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }

    $sql .= " ORDER BY created_at DESC";

    if ($limit !== null) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get published news articles
 */
function getNews(?int $limit = null): array {
    global $pdo;

    $sql = "SELECT * FROM news WHERE is_published = 1 ORDER BY created_at DESC";

    if ($limit !== null) {
        $sql .= " LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    return $pdo->query($sql)->fetchAll();
}

/**
 * Get gallery items with optional type and category filter
 */
function getGallery(?string $type = null, ?string $category = null): array {
    global $pdo;

    $sql = "SELECT * FROM gallery WHERE 1=1";
    $params = [];

    if ($type !== null) {
        $sql .= " AND type = ?";
        $params[] = $type;
    }

    if ($category !== null) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get leadership team ordered by display_order
 */
function getLeadership(): array {
    global $pdo;
    return $pdo->query("SELECT * FROM leadership ORDER BY display_order ASC")->fetchAll();
}

/**
 * Sanitize user input for safe display
 */
function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in as admin
 */
function isAdmin(): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Redirect to given URL
 */
function redirect(string $url): void {
    header("Location: {$url}");
    exit;
}

/**
 * Redirect to login if user is not admin
 */
function redirectIfNotAdmin(): void {
    if (!isAdmin()) {
        redirect('login.php');
    }
}

/**
 * Format MySQL datetime string to readable format
 */
function formatDate(string $date): string {
    $dt = new DateTime($date);
    return $dt->format('F j, Y');
}

/**
 * Truncate text to specified length with ellipsis
 */
function truncate(string $text, int $length = 100): string {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Generate CSRF token
 */
/**
 * Get all site settings as key => value array, or single setting by key
 */
function getSettings(?string $key = null, string $group = null): array|string|null {
    global $pdo;
    static $cache = null;

    if ($cache === null) {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $rows = $stmt->fetchAll();
        $cache = array_column($rows, 'setting_value', 'setting_key');
    }

    if ($key !== null) {
        return $cache[$key] ?? null;
    }

    return $cache;
}

// Get a single setting value from site_settings table
function getSetting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Get all settings as key=>value array (optionally filter by group)
function getAllSettings($group = null) {
    global $pdo;
    try {
        if ($group) {
            $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM site_settings WHERE setting_group = ?");
            $stmt->execute([$group]);
        } else {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        }
        $rows = $stmt->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

// Update a setting value (used in admin)
function updateSetting($key, $value) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    return $stmt->execute([$key, $value, $value]);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken(?string $token): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return hash_equals($_SESSION['csrf_token'] ?? '', $token ?? '');
}

?>
