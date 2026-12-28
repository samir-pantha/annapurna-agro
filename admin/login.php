<?php
session_start();
if (isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../includes/functions.php';
    require_once '../includes/mail-helper.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $attempts = $_SESSION['login_attempts'] ?? 0;

    if ($attempts >= 5) {
        $error = 'Too many failed attempts. Please try again later.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            unset($_SESSION['login_attempts']);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);

            // Log login
            $ipAddress = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
            $deviceLog = preg_match('/Mobile|Android|iPhone|iPad/i', $userAgent) ? 'Mobile / Tablet' : 'Desktop';
            $browserLog = str_contains($userAgent, 'Chrome') ? 'Google Chrome' : (str_contains($userAgent, 'Firefox') ? 'Mozilla Firefox' : (str_contains($userAgent, 'Safari') ? 'Apple Safari' : (str_contains($userAgent, 'Edge') ? 'Microsoft Edge' : (str_contains($userAgent, 'Opera') ? 'Opera' : 'Unknown'))));
            $logStmt = $pdo->prepare("INSERT INTO admin_login_logs (username, ip_address, browser, device) VALUES (?, ?, ?, ?)");
            $logStmt->execute([$admin['username'], $ipAddress, $browserLog, $deviceLog]);

            // Send login alert email
            try {
                sendLoginAlert($admin['username']);
            } catch (Exception $e) {
                error_log("Login alert email failed: " . $e->getMessage());
            }

            header('Location: index.php'); exit;
        } else {
            $_SESSION['login_attempts'] = ++$attempts;
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Annapurna Agro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#2d6a4f', 'primary-dark': '#1b4332', 'primary-light': '#40916c', accent: '#52b788' }, fontFamily: { sans: ['Poppins', 'sans-serif'] } } } }
    </script>
    <script>
        (function() {
            try {
                const s = localStorage.getItem('theme');
                if (s === 'dark') document.documentElement.classList.add('dark');
            } catch(e) {}
        })();
    </script>
</head>
<body class="font-sans min-h-screen bg-gradient-to-br from-primary-dark to-primary dark:from-gray-950 dark:to-gray-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="mb-4">
                    <img src="../assets/images/Logo/companylogo.png" alt="Annapurna Agro Industries" class="h-20 w-auto object-contain mx-auto bg-primary/5 dark:bg-primary/10 rounded-xl p-2 drop-shadow-[0_0_8px_rgba(82,183,136,0.6)] dark:drop-shadow-[0_0_12px_rgba(82,183,136,0.8)]" onerror="this.style.display='none'">
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Admin Login</h2>
                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Annapurna Agro Industries</p>
            </div>
            <?php if ($error): ?>
                <div class="bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-sm font-medium px-4 py-3 rounded-xl mb-4 border border-red-100 dark:border-red-800"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Username</label>
                    <input type="text" name="username" autocomplete="username" required class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-xl text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                    <input type="password" name="password" autocomplete="current-password" required class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-xl text-sm focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition">
                </div>
                <button type="submit" class="w-full bg-accent hover:bg-primary text-white font-semibold py-3 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-accent/25">Login</button>
            </form>
            <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-6"><a href="../index.php" class="text-primary dark:text-accent hover:underline">&larr; Back to Website</a></p>
        </div>
    </div>
</body>
</html>
