<?php
require_once __DIR__ . '/PHPMailer.php';
require_once __DIR__ . '/SMTP.php';
require_once __DIR__ . '/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ============================================
// SMTP SETTINGS — Brevo (300 emails/day FREE)
// ============================================
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp-relay.brevo.com');
define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
define('SMTP_USER', getenv('SMTP_USER') ?: '');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
define('SMTP_FROM', getenv('SMTP_FROM') ?: '');
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Annapurna Agro Admin');

// Who receives alerts
define('ALERT_EMAIL_TO', getenv('ALERT_EMAIL_TO') ?: '');

// Local backup
define('ALERTS_DIR', __DIR__ . '/../admin/email-alerts/');

function saveAlertFile($filename, $html, $type) {
    if (!is_dir(ALERTS_DIR)) mkdir(ALERTS_DIR, 0755, true);
    $jsonFile = ALERTS_DIR . pathinfo($filename, PATHINFO_FILENAME) . '.json';
    file_put_contents($jsonFile, json_encode([
        'time' => date('Y-m-d H:i:s'),
        'type' => $type,
        'html_file' => $filename,
        'read' => false
    ]));
    file_put_contents(ALERTS_DIR . $filename, $html);
}

function sendEmail($to, $subject, $bodyHTML, $type = 'alert') {
    $filename = date('Y-m-d_H-i-s') . '_' . time() . '.html';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->Port       = SMTP_PORT;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($to);
        $mail->CharSet  = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject  = $subject;
        $mail->Body     = $bodyHTML;
        $mail->AltBody  = strip_tags($bodyHTML);

        $mail->send();
        saveAlertFile($filename, $bodyHTML, $type . ' (SENT OK)');
        return true;
    } catch (Exception $e) {
        saveAlertFile($filename, $bodyHTML, $type . ' (FAILED: ' . $mail->ErrorInfo . ')');
        return false;
    }
}

function getUnreadAlerts() {
    $count = 0;
    if (!is_dir(ALERTS_DIR)) return 0;
    foreach (glob(ALERTS_DIR . '*.json') as $f) {
        $data = json_decode(file_get_contents($f), true);
        if ($data && !$data['read']) $count++;
    }
    return $count;
}

function getAlertsList($limit = 50) {
    $alerts = [];
    if (!is_dir(ALERTS_DIR)) return $alerts;
    $files = glob(ALERTS_DIR . '*.json');
    rsort($files);
    foreach (array_slice($files, 0, $limit) as $f) {
        $data = json_decode(file_get_contents($f), true);
        if ($data) $alerts[] = $data;
    }
    return $alerts;
}

function markAlertRead($filename) {
    $j = ALERTS_DIR . $filename;
    if (file_exists($j)) {
        $d = json_decode(file_get_contents($j), true);
        if ($d) { $d['read'] = true; file_put_contents($j, json_encode($d)); }
    }
}

function markAllAlertsRead() {
    if (!is_dir(ALERTS_DIR)) return;
    foreach (glob(ALERTS_DIR . '*.json') as $f) {
        $d = json_decode(file_get_contents($f), true);
        if ($d) { $d['read'] = true; file_put_contents($f, json_encode($d)); }
    }
}

function sendLoginAlert($username) {
    date_default_timezone_set('Asia/Kathmandu');
    $t = date('D, d M Y h:i:s A T');
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $dev = preg_match('/Mobile|Android|iPhone|iPad/i', $ua) ? 'Mobile / Tablet' : 'Desktop';
    $bw = str_contains($ua, 'Chrome') ? 'Google Chrome' : (str_contains($ua, 'Firefox') ? 'Mozilla Firefox' : (str_contains($ua, 'Safari') ? 'Apple Safari' : (str_contains($ua, 'Edge') ? 'Microsoft Edge' : (str_contains($ua, 'Opera') ? 'Opera' : 'Unknown'))));

    sendEmail(ALERT_EMAIL_TO, 'Admin Login Alert - Annapurna Agro',
        '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
        body{font-family:Arial,sans-serif;background:#f3f4f6;margin:0}.w{max-width:560px;margin:30px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08)}
        .h{background:#1b4332;padding:28px 32px;text-align:center}.h h1{color:#fff;font-size:20px;margin:0}.h p{color:#52b788;font-size:13px;margin:6px 0 0}
        .ab{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px 20px;margin:24px 24px 0;border-radius:8px}.ab p{margin:0;font-size:13px;color:#92400e;font-weight:500}
        .c{padding:24px 32px}.c h2{font-size:18px;color:#1b4332;margin:0 0 6px}.c p.sub{font-size:13px;color:#6b7280;margin:0 0 20px}
        .d{width:100%;border-collapse:collapse;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden}.d tr:nth-child(even){background:#f9fafb}
        .d td{padding:12px 16px;font-size:13px}.d td:first-child{color:#6b7280;font-weight:600;width:140px;border-right:1px solid #e5e7eb}.d td:last-child{color:#111827;font-weight:500}
        .warn{background:#fef2f2;border-radius:10px;padding:14px 18px;margin-top:20px;border:1px solid #fecaca}.warn p{margin:0;font-size:13px;color:#991b1b}
        .foot{background:#f9fafb;padding:16px 32px;border-top:1px solid #e5e7eb;text-align:center}.foot p{font-size:11px;color:#9ca3af;margin:0;line-height:1.6}
        </style></head><body><div class="w">
        <div class="h"><h1>Annapurna Agro Industries Pvt. Ltd.</h1><p>Admin Security Notification</p></div>
        <div class="ab"><p>A new admin login was detected on your website.</p></div>
        <div class="c"><h2>Admin Login Detected</h2><p class="sub">Someone logged in:</p>
        <table class="d">
        <tr><td>Username</td><td>'.htmlspecialchars($username).'</td></tr>
        <tr><td>Date &amp; Time</td><td>'.$t.'</td></tr>
        <tr><td>IP Address</td><td>'.htmlspecialchars($ip).'</td></tr>
        <tr><td>Device</td><td>'.$dev.'</td></tr>
        <tr><td>Browser</td><td>'.htmlspecialchars($bw).'</td></tr>
        </table>
        <div class="warn"><p>If this was NOT you, change your password now.</p></div>
        </div>
        <div class="foot"><p>Automated alert from <strong>Annapurna Agro Admin</strong><br>Do not reply.</p></div>
        </div></body></html>', 'login');
}

function sendPasswordChangeAlert($username) {
    date_default_timezone_set('Asia/Kathmandu');
    $t = date('D, d M Y h:i:s A T');
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

    sendEmail(ALERT_EMAIL_TO, 'Password Changed - Annapurna Agro',
        '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
        body{font-family:Arial,sans-serif;background:#f3f4f6;margin:0}.w{max-width:560px;margin:30px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08)}
        .h{background:#1b4332;padding:28px 32px;text-align:center}.h h1{color:#fff;font-size:20px;margin:0}.h p{color:#52b788;font-size:13px;margin:6px 0 0}
        .ab{background:#dcfce7;border-left:4px solid #16a34a;padding:14px 20px;margin:24px 24px 0;border-radius:8px}.ab p{margin:0;font-size:13px;color:#166534;font-weight:500}
        .c{padding:24px 32px}.c h2{font-size:18px;color:#1b4332;margin:0 0 6px}.c p.sub{font-size:13px;color:#6b7280;margin:0 0 20px}
        .d{width:100%;border-collapse:collapse;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden}.d tr:nth-child(even){background:#f9fafb}
        .d td{padding:12px 16px;font-size:13px}.d td:first-child{color:#6b7280;font-weight:600;width:140px;border-right:1px solid #e5e7eb}.d td:last-child{color:#111827;font-weight:500}
        .foot{background:#f9fafb;padding:16px 32px;border-top:1px solid #e5e7eb;text-align:center}.foot p{font-size:11px;color:#9ca3af;margin:0;line-height:1.6}
        </style></head><body><div class="w">
        <div class="h"><h1>Annapurna Agro Industries Pvt. Ltd.</h1><p>Password Change Alert</p></div>
        <div class="ab"><p>Admin password was changed.</p></div>
        <div class="c"><h2>Details</h2><p class="sub">Password updated:</p>
        <table class="d">
        <tr><td>Username</td><td>'.htmlspecialchars($username).'</td></tr>
        <tr><td>Date &amp; Time</td><td>'.$t.'</td></tr>
        <tr><td>IP Address</td><td>'.htmlspecialchars($ip).'</td></tr>
        </table>
        </div>
        <div class="foot"><p>Automated alert from <strong>Annapurna Agro Admin</strong><br>Do not reply.</p></div>
        </div></body></html>', 'password_change');
}
