<div id="chatbot-widget">
<?php
if (!function_exists('getSetting')) {
    require_once __DIR__ . '/functions.php';
}

function getChatbotConfigValue(PDO $pdo, string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        try {
            $rows = $pdo->query("SELECT config_key, config_value FROM chatbot_config")->fetchAll(PDO::FETCH_ASSOC);
            $cache = [];
            foreach ($rows as $row) { $cache[$row['config_key']] = $row['config_value']; }
        } catch (Exception $e) { $cache = []; }
    }
    return $cache[$key] ?? $default;
}

$hasChatbotConfig = false;
try { $pdo->query("SELECT 1 FROM chatbot_config LIMIT 1"); $hasChatbotConfig = true; } catch (Exception $e) {}

$chatbotCompanyInfo = [
    'name'          => getSetting('company_name', 'Annapurna Agro Industries Pvt. Ltd.'),
    'established'   => '2007',
    'location'      => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'location_text', getSetting('address', 'Madhawaliya VDC-8, Rupandehi, Nepal')) : getSetting('address', 'Madhawaliya VDC-8, Rupandehi, Nepal'),
    'shortLocation' => getSetting('address_short', 'Rupandehi, Nepal'),
    'phone1'        => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'phone1', getSetting('phone_1', '+977-71-5438002')) : getSetting('phone_1', '+977-71-5438002'),
    'phone2'        => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'phone2', getSetting('phone_2', '+977-71-5614092')) : getSetting('phone_2', '+977-71-5614092'),
    'whatsapp'      => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'whatsapp', getSetting('whatsapp', '977715438002')) : getSetting('whatsapp', '977715438002'),
    'email'         => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'email', getSetting('email', 'info@annapurnaagro.com.np')) : getSetting('email', 'info@annapurnaagro.com.np'),
    'officeHours'   => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'office_hours', getSetting('office_hours', 'Sunday to Friday, 9:00 AM to 5:00 PM')) : getSetting('office_hours', 'Sunday to Friday, 9:00 AM to 5:00 PM'),
    'closedDays'    => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'closed_days', 'Saturday') : 'Saturday',
    'mapUrl'        => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'map_url', getSetting('map_view_url', '')) : getSetting('map_view_url', ''),
    'welcomeMsg'    => $hasChatbotConfig ? getChatbotConfigValue($pdo, 'welcome_message', '') : '',
    'website'       => preg_replace('#^https?://#', '', $_SERVER['HTTP_HOST'] ?? 'annapurnaagro.com.np'),
];

$hasChatbotProducts = false;
try { $pdo->query("SELECT 1 FROM chatbot_products LIMIT 1"); $hasChatbotProducts = true; } catch (Exception $e) {}

if ($hasChatbotProducts) {
    $rows = $pdo->query("SELECT * FROM chatbot_products ORDER BY sort_order ASC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
    $chatbotProducts = array_map(function (array $p): array {
        return [
            'id' => (int)($p['id'] ?? 0), 'name' => (string)($p['name'] ?? ''),
            'category' => (string)($p['category'] ?? ''), 'brand' => (string)($p['brand'] ?? ''),
            'weights' => json_decode($p['weights'] ?? '[]', true) ?: [],
            'shortDescription' => (string)($p['short_description'] ?? ''),
            'fullDescription' => (string)($p['full_description'] ?? ''),
            'priceInfo' => (string)($p['price_info'] ?? 'Contact us for pricing'),
            'isAvailable' => (bool)($p['is_available'] ?? true),
        ];
    }, $rows);
} else {
    $chatbotProducts = array_map(function (array $p): array {
        return [
            'id' => (int)($p['id'] ?? 0), 'name' => (string)($p['name'] ?? ''),
            'category' => (string)($p['category'] ?? ''), 'brand' => (string)($p['brand'] ?? ''),
            'weights' => [], 'shortDescription' => (string)($p['short_description'] ?? ''),
            'fullDescription' => (string)($p['full_description'] ?? ''),
            'priceInfo' => 'Contact us for pricing', 'isAvailable' => true,
        ];
    }, getProducts());
}
?>
<style>
  #chatbot-widget {
    --chat-primary: #2d6a4f; --chat-primary-dark: #1b4332; --chat-accent: #d8f3dc;
    --chat-cream: #f7fbf8; --chat-border: #d9e6dc; --chat-text: #173123;
    --chat-muted: #6a7c70; --chat-shadow: 0 24px 60px rgba(27,67,50,0.18);
    --chat-dark-bg: #102317; --chat-dark-panel: #0e241b; --chat-dark-border: #4d674d;
    --chat-dark-text: #eef6ef; --chat-dark-muted: #a7b8a8;
    font-family: 'Poppins', sans-serif;
  }
  #chatbot-widget, #chatbot-widget * { box-sizing: border-box; font-family: inherit; }
  #chatbot-widget .chatbot-hidden { display: none !important; }
  #chatbot-widget .chatbot-toggle {
    position: fixed; left: 1.5rem; bottom: 1.5rem; z-index: 9999;
    width: 3.75rem; height: 3.75rem; border: 0; border-radius: 9999px;
    background: linear-gradient(135deg, var(--chat-primary), var(--chat-primary-dark));
    color: #fff; display: flex; align-items: center; justify-content: center;
    cursor: pointer; box-shadow: 0 18px 35px rgba(45,106,79,0.3);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
  }
  #chatbot-widget .chatbot-toggle:hover { transform: translateY(-2px); box-shadow: 0 22px 38px rgba(45,106,79,0.36); }
  #chatbot-widget .chatbot-toggle-ring {
    position: absolute; inset: -0.35rem; border-radius: 9999px;
    border: 2px solid rgba(82,183,136,0.35); animation: chatbotPulse 1.8s ease-out infinite; pointer-events: none;
  }
  #chatbot-widget .chatbot-badge {
    position: absolute; top: -0.3rem; right: -0.2rem; width: 1.4rem; height: 1.4rem;
    border-radius: 50%; border: 2px solid #fff; background: #ef4444; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; font-weight: 700; box-shadow: 0 8px 20px rgba(239,68,68,0.35);
  }
  #chatbot-widget .chatbot-window {
    position: fixed; left: 1.5rem; bottom: 6.4rem; z-index: 9998;
    width: 23rem; max-width: calc(100vw - 2rem); height: 33rem;
    border-radius: 1.5rem; border: 1px solid var(--chat-border); background: #fff;
    box-shadow: var(--chat-shadow); overflow: hidden; display: flex; flex-direction: column;
    opacity: 0; visibility: hidden; transform: translateY(18px) scale(0.98);
    transition: opacity 0.24s ease, transform 0.24s ease, visibility 0.24s ease;
  }
  #chatbot-widget .chatbot-window.is-open { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
  #chatbot-widget .chatbot-window.dark-mode { background: var(--chat-dark-bg); border-color: var(--chat-dark-border); box-shadow: 0 24px 60px rgba(0,0,0,0.46); }
  #chatbot-widget .chatbot-header { padding: 1rem 1rem 0.85rem; background: linear-gradient(180deg,rgba(216,243,220,0.72),rgba(255,255,255,0.96)); border-bottom: 1px solid rgba(217,230,220,0.9); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-header { background: linear-gradient(180deg,rgba(14,36,27,0.96),rgba(16,35,23,0.98)); border-bottom-color: rgba(77,103,77,0.9); }
  #chatbot-widget .chatbot-header-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.85rem; }
  #chatbot-widget .chatbot-brand { display: flex; align-items: flex-start; gap: 0.75rem; min-width: 0; flex: 1; }
  #chatbot-widget .chatbot-brand-badge { width: 2.5rem; height: 2.5rem; border-radius: 0.9rem; background: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 12px 24px rgba(45,106,79,0.24); flex-shrink: 0; overflow: hidden; padding: 0.2rem; border: 1px solid rgba(45,106,79,0.1); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-brand-badge { background: rgba(255,255,255,0.06); border-color: rgba(82,183,136,0.34); box-shadow: 0 0 0 1px rgba(82,183,136,0.12),0 0 18px rgba(82,183,136,0.2),0 14px 28px rgba(0,0,0,0.32); }
  #chatbot-widget .chatbot-brand-copy { min-width: 0; }
  #chatbot-widget .chatbot-title { color: var(--chat-text); font-size: 0.98rem; font-weight: 700; line-height: 1.25; margin: 0; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-title { color: var(--chat-dark-text); }
  #chatbot-widget .chatbot-subtitle { display: flex; align-items: center; gap: 0.35rem; margin-top: 0.3rem; color: var(--chat-muted); font-size: 0.74rem; line-height: 1.3; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-subtitle { color: var(--chat-dark-muted); }
  #chatbot-widget .chatbot-status-dot { width: 0.5rem; height: 0.5rem; border-radius: 50%; background: #22c55e; box-shadow: 0 0 0 4px rgba(34,197,94,0.14); flex-shrink: 0; }
  #chatbot-widget .chatbot-tools { display: flex; align-items: center; gap: 0.35rem; flex-shrink: 0; }
  #chatbot-widget .chatbot-tool { width: 2rem; height: 2rem; border: 0; border-radius: 9999px; background: rgba(45,106,79,0.08); color: var(--chat-primary); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: background-color 0.2s ease,transform 0.2s ease; }
  #chatbot-widget .chatbot-tool:hover { background: rgba(45,106,79,0.16); transform: translateY(-1px); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-tool { background: rgba(255,255,255,0.06); color: var(--chat-dark-text); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-tool:hover { background: rgba(255,255,255,0.12); }
  #chatbot-widget .chatbot-body { flex: 1; overflow-y: auto; padding: 1rem; background: linear-gradient(180deg,#ffffff 0%,var(--chat-cream) 100%); display: flex; flex-direction: column; gap: 0.95rem; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-body { background: linear-gradient(180deg,#102317 0%,#0b1a12 100%); }
  #chatbot-widget .chatbot-body::-webkit-scrollbar { width: 6px; }
  #chatbot-widget .chatbot-body::-webkit-scrollbar-thumb { background: rgba(45,106,79,0.5); border-radius: 999px; }
  #chatbot-widget .chatbot-row { display: flex; gap: 0.65rem; align-items: flex-end; max-width: 92%; }
  #chatbot-widget .chatbot-row.user { margin-left: auto; justify-content: flex-end; }
  #chatbot-widget .chatbot-avatar { width: 2rem; height: 2rem; border-radius: 9999px; background: #fff; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; padding: 0.12rem; box-shadow: 0 8px 18px rgba(45,106,79,0.16); border: 1px solid rgba(45,106,79,0.1); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-avatar { background: rgba(255,255,255,0.08); border-color: rgba(82,183,136,0.34); box-shadow: 0 0 0 1px rgba(82,183,136,0.1),0 0 14px rgba(82,183,136,0.18),0 10px 22px rgba(0,0,0,0.28); }
  #chatbot-widget .chatbot-logo { width: 100%; height: 100%; object-fit: contain; display: block; filter: drop-shadow(0 2px 5px rgba(45,106,79,0.18)); transition: filter 0.2s ease; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-logo { filter: drop-shadow(0 0 4px rgba(82,183,136,0.32)) drop-shadow(0 0 10px rgba(82,183,136,0.18)); }
  #chatbot-widget .chatbot-bubble-wrap { display: flex; flex-direction: column; gap: 0.45rem; }
  #chatbot-widget .chatbot-bubble { padding: 0.9rem 1rem; border-radius: 1.15rem; font-size: 0.875rem; line-height: 1.55; word-break: break-word; box-shadow: 0 10px 24px rgba(15,23,42,0.06); }
  #chatbot-widget .chatbot-bubble.bot { background: #fff; color: var(--chat-text); border-top-left-radius: 0.35rem; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-bubble.bot { background: var(--chat-dark-panel); color: var(--chat-dark-text); box-shadow: none; }
  #chatbot-widget .chatbot-bubble.user { background: linear-gradient(135deg,var(--chat-primary),var(--chat-primary-dark)); color: #fff; border-top-right-radius: 0.35rem; }
  #chatbot-widget .chatbot-time { font-size: 0.68rem; color: var(--chat-muted); padding: 0 0.2rem; }
  #chatbot-widget .chatbot-row.user .chatbot-time { color: rgba(255,255,255,0.8); text-align: right; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-time { color: var(--chat-dark-muted); }
  #chatbot-widget .chatbot-chips { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-left: 2.65rem; margin-top: -0.15rem; }
  #chatbot-widget .chatbot-chip { border: 1px solid rgba(45,106,79,0.18); background: rgba(216,243,220,0.72); color: var(--chat-primary); border-radius: 9999px; padding: 0.45rem 0.85rem; font-size: 0.75rem; font-weight: 500; cursor: pointer; transition: transform 0.18s ease,background-color 0.18s ease,border-color 0.18s ease; }
  #chatbot-widget .chatbot-chip:hover { transform: translateY(-1px); background: rgba(216,243,220,1); border-color: rgba(45,106,79,0.26); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-chip { background: rgba(104,61,23,0.2); border-color: rgba(104,61,23,0.38); color: #d7b37c; }
  #chatbot-widget .chatbot-footer { padding: 0.85rem 1rem 1rem; border-top: 1px solid rgba(217,230,220,0.95); background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-footer { background: rgba(14,36,27,0.96); border-top-color: rgba(77,103,77,0.9); }
  #chatbot-widget .chatbot-input-row { display: flex; align-items: center; gap: 0.7rem; padding: 0.35rem; border-radius: 9999px; background: #f3f8f4; border: 1px solid rgba(45,106,79,0.1); }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-input-row { background: rgba(16,35,23,0.88); border-color: rgba(77,103,77,0.85); }
  #chatbot-widget .chatbot-input { flex: 1; min-width: 0; border: 0; background: transparent; padding: 0.55rem 0.2rem 0.55rem 0.8rem; color: var(--chat-text); font-size: 0.875rem; outline: none; }
  #chatbot-widget .chatbot-input::placeholder { color: #90a39a; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-input { color: var(--chat-dark-text); }
  #chatbot-widget .chatbot-send { width: 2.5rem; height: 2.5rem; border: 0; border-radius: 9999px; background: linear-gradient(135deg,var(--chat-primary),var(--chat-primary-dark)); color: #fff; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; box-shadow: 0 10px 20px rgba(45,106,79,0.22); }
  #chatbot-widget .chatbot-send:hover { transform: translateY(-1px); }
  #chatbot-widget .chatbot-typing { display: inline-flex; align-items: center; gap: 0.32rem; }
  #chatbot-widget .chatbot-dot { width: 0.42rem; height: 0.42rem; border-radius: 50%; background: rgba(45,106,79,0.65); animation: chatbotBounce 1.2s ease-in-out infinite; }
  #chatbot-widget .chatbot-window.dark-mode .chatbot-dot { background: rgba(255,255,255,0.7); }
  #chatbot-widget .chatbot-dot:nth-child(2) { animation-delay: 0.16s; }
  #chatbot-widget .chatbot-dot:nth-child(3) { animation-delay: 0.32s; }
  @keyframes chatbotPulse { 0%{transform:scale(1);opacity:0.65} 70%,100%{transform:scale(1.42);opacity:0} }
  @keyframes chatbotBounce { 0%,80%,100%{transform:translateY(0);opacity:0.45} 40%{transform:translateY(-4px);opacity:1} }
  @media (max-width: 640px) {
    #chatbot-widget .chatbot-toggle { left:1rem; bottom:1rem; width:3.4rem; height:3.4rem; }
    #chatbot-widget .chatbot-window { left:1rem; bottom:5.45rem; width:calc(100vw - 2rem); height:min(32rem,calc(100vh - 7rem)); }
    #chatbot-widget .chatbot-chips { margin-left:0; }
    #chatbot-widget .chatbot-row { max-width:100%; }
  }
</style>

<button id="chatbotToggle" class="chatbot-toggle" type="button" aria-label="Open chatbot">
  <span id="chatbotRing" class="chatbot-toggle-ring"></span>
  <span id="chatbotBadge" class="chatbot-badge">1</span>
  <svg id="chatbotIconOpen" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M7 18.5C5.343 18.5 4 17.157 4 15.5V7.5C4 5.843 5.343 4.5 7 4.5H17C18.657 4.5 20 5.843 20 7.5V15.5C20 17.157 18.657 18.5 17 18.5H11L7 21V18.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
  </svg>
  <svg id="chatbotIconClose" class="chatbot-hidden" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
    <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
  </svg>
</button>

<div id="chatbotWindow" class="chatbot-window" aria-live="polite">
  <div class="chatbot-header">
    <div class="chatbot-header-row">
      <div class="chatbot-brand">
        <div class="chatbot-brand-badge">
          <img class="chatbot-logo" src="assets/images/Logo/companylogo.png" alt="Annapurna Agro logo">
        </div>
        <div class="chatbot-brand-copy">
          <h3 class="chatbot-title">Annapurna Agro Assistant</h3>
          <div class="chatbot-subtitle">
            <span class="chatbot-status-dot"></span>
            <span>Online &middot; Replies instantly</span>
          </div>
        </div>
      </div>
      <div class="chatbot-tools">
        <button id="chatbotRefresh" class="chatbot-tool" type="button" aria-label="Refresh chat">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 11A8 8 0 1 0 17.66 16.66" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 4V11H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <button id="chatbotMinimize" class="chatbot-tool" type="button" aria-label="Minimize chat">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </div>
    </div>
  </div>
  <div id="chatbotBody" class="chatbot-body"></div>
  <div class="chatbot-footer">
    <form id="chatbotForm">
      <div class="chatbot-input-row">
        <input id="chatbotInput" class="chatbot-input" type="text" placeholder="Enter message" autocomplete="off">
        <button id="chatbotSend" class="chatbot-send" type="submit" aria-label="Send message">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M21 3L10 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 3L14 21L10 14L3 10L21 3Z" fill="currentColor" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    var STORAGE_KEY = 'annapurna_chatbot_state_v2';
    var COMPANY_INFO = <?= json_encode($chatbotCompanyInfo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    var PRODUCTS = <?= json_encode($chatbotProducts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

    var toggleButton = document.getElementById('chatbotToggle');
    var badge        = document.getElementById('chatbotBadge');
    var ring         = document.getElementById('chatbotRing');
    var openIcon     = document.getElementById('chatbotIconOpen');
    var closeIcon    = document.getElementById('chatbotIconClose');
    var windowEl     = document.getElementById('chatbotWindow');
    var bodyEl       = document.getElementById('chatbotBody');
    var formEl       = document.getElementById('chatbotForm');
    var inputEl      = document.getElementById('chatbotInput');
    var minimizeEl   = document.getElementById('chatbotMinimize');
    var refreshEl    = document.getElementById('chatbotRefresh');

    if (!toggleButton || !windowEl || !bodyEl || !formEl || !inputEl) return;

    var isTyping = false;
    var state = loadState();

    function loadState() {
      try {
        var raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) return { isOpen: false, unread: 1, messages: [getInitialBotMessage()] };
        var parsed = JSON.parse(raw);
        if (!parsed.messages || !parsed.messages.length) throw new Error('invalid');
        return parsed;
      } catch(e) {
        return { isOpen: false, unread: 1, messages: [getInitialBotMessage()] };
      }
    }

    function saveState() { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); }
    function isDarkMode() { return document.documentElement.classList.contains('dark'); }
    function syncDarkMode() { windowEl.classList.toggle('dark-mode', isDarkMode()); }
    function formatTime(iso) { return new Intl.DateTimeFormat('en-US', { hour: 'numeric', minute: '2-digit' }).format(new Date(iso)); }

    function getInitialBotMessage() {
      var welcome = COMPANY_INFO.welcomeMsg && COMPANY_INFO.welcomeMsg.trim()
        ? COMPANY_INFO.welcomeMsg
        : "Namaste! I'm the " + COMPANY_INFO.name + " Assistant!\nHow can I help you today?\nYou can ask me about our products, location, office hours, prices, or anything else!";
      return { role: 'bot', text: welcome, chips: ['Products', 'Location', 'Contact Us', 'Office Hours'], time: new Date().toISOString() };
    }

    function escapeHtml(v) {
      return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
    }

    function messageMarkup(msg) {
      var safeText = escapeHtml(msg.text).replace(/\n/g,'<br>');
      var chips = msg.chips && msg.chips.length
        ? '<div class="chatbot-chips">' + msg.chips.map(function(c){ return '<button type="button" class="chatbot-chip" data-chip="'+escapeHtml(c)+'">'+escapeHtml(c)+'</button>'; }).join('') + '</div>'
        : '';
      if (msg.role === 'user') {
        return '<div class="chatbot-row user"><div class="chatbot-bubble-wrap"><div class="chatbot-bubble user">'+safeText+'</div><div class="chatbot-time">'+formatTime(msg.time)+'</div></div></div>';
      }
      return '<div class="chatbot-row bot"><div class="chatbot-avatar"><img class="chatbot-logo" src="assets/images/Logo/companylogo.png" alt=""></div><div class="chatbot-bubble-wrap"><div class="chatbot-bubble bot">'+safeText+'</div><div class="chatbot-time">'+formatTime(msg.time)+'</div></div></div>' + chips;
    }

    function renderMessages() {
      bodyEl.innerHTML = state.messages.map(messageMarkup).join('');
      if (isTyping) {
        var t = document.createElement('div');
        t.id = 'chatbotTyping';
        t.innerHTML = '<div class="chatbot-row bot"><div class="chatbot-avatar"><img class="chatbot-logo" src="assets/images/Logo/companylogo.png" alt=""></div><div class="chatbot-bubble-wrap"><div class="chatbot-bubble bot"><div class="chatbot-typing"><span class="chatbot-dot"></span><span class="chatbot-dot"></span><span class="chatbot-dot"></span></div></div></div></div>';
        bodyEl.appendChild(t);
      }
      requestAnimationFrame(function(){ bodyEl.scrollTop = bodyEl.scrollHeight; });
    }

    function updateToggleUi() {
      badge.classList.toggle('chatbot-hidden', state.unread <= 0 || state.isOpen);
      ring.classList.toggle('chatbot-hidden', state.isOpen);
      openIcon.classList.toggle('chatbot-hidden', state.isOpen);
      closeIcon.classList.toggle('chatbot-hidden', !state.isOpen);
      windowEl.classList.toggle('is-open', state.isOpen);
    }

    function setOpen(open) {
      state.isOpen = open;
      if (open) { state.unread = 0; setTimeout(function(){ inputEl.focus(); bodyEl.scrollTop = bodyEl.scrollHeight; }, 60); }
      saveState(); updateToggleUi();
    }

    function matches(msg, kw) { return kw.some(function(k){ return msg.includes(k.toLowerCase()); }); }
    function getAvailableProducts() { return PRODUCTS.filter(function(p){ return p.isAvailable !== false; }); }
    function getDefaultProductChips() { return getAvailableProducts().slice(0,4).map(function(p){ return p.name; }); }
    function findProductByMessage(msg) {
      return PRODUCTS.find(function(p){
        return [p.name||'',p.brand||'',p.category||'',p.shortDescription||''].some(function(v){ return v && msg.includes(v.toLowerCase()); });
      }) || null;
    }
    function getCategoryLabel(c) { return {broiler:'Broiler Feed',layer:'Layer Feed',cattle:'Cattle Feed',pig:'Pig Feed'}[c] || c; }

    function getProductCard(p) {
      if (p.isAvailable === false) return { text: p.name+'\n\nThis product is currently unavailable. Please contact us for alternatives.\n\n📞 '+COMPANY_INFO.phone1, chips: ['Contact Us','Products'] };
      var desc = p.fullDescription || p.shortDescription || 'Product details available from our team.';
      return {
        text: '🌾 '+p.name+'\n\n'+desc+(p.category?'\nCategory: '+getCategoryLabel(p.category):'')+(p.brand?'\nBrand: '+p.brand:'')+(p.weights&&p.weights.length?'\nAvailable Weights: '+p.weights.join(', '):'') +'\nPrice: '+(p.priceInfo||'Contact us for pricing'),
        chips: ['Prices','Contact Us','Products']
      };
    }

    function getBotResponse(userMsg) {
      var msg = userMsg.toLowerCase().trim();
      var product = findProductByMessage(msg);
      var avail = getAvailableProducts();

      if (matches(msg,['hello','hi','hey','namaste','namaskar','good morning','good evening','good afternoon']))
        return { text:'Namaste! Welcome to '+COMPANY_INFO.name+'!\n\nI can help you with products, location, contact details, office hours and prices.', chips:['Products','Location','Contact Us','Office Hours'] };

      if (matches(msg,['products','product','feeds','feed','what do you sell','available'])) {
        var names = avail.map(function(p){ return '• '+p.name; }).join('\n');
        var unavailCount = PRODUCTS.filter(function(p){ return !p.isAvailable; }).length;
        return { text:'Here are our available products:\n\n'+(names||'Please contact us for availability.')+(unavailCount?'\n\n⚠️ '+unavailCount+' product(s) currently unavailable.':'')+'\n\nWhich would you like to know more about?', chips:getDefaultProductChips() };
      }

      if (product) return getProductCard(product);

      if (matches(msg,['location','address','map','where','directions','find']))
        return { text:'📍 We are located at:\n\n'+COMPANY_INFO.location+(COMPANY_INFO.mapUrl?'\n\n🗺️ Open Google Maps:\n'+COMPANY_INFO.mapUrl:''), chips:['Contact Us','Office Hours','Products'] };

      if (matches(msg,['contact','phone','email','call','whatsapp','contact us','reach']))
        return { text:'📞 Contact '+COMPANY_INFO.name+':\n\nPhone 1: '+COMPANY_INFO.phone1+(COMPANY_INFO.phone2?'\nPhone 2: '+COMPANY_INFO.phone2:'')+(COMPANY_INFO.whatsapp?'\nWhatsApp: +'+COMPANY_INFO.whatsapp:'')+(COMPANY_INFO.email?'\nEmail: '+COMPANY_INFO.email:'')+'\n\n📍 '+COMPANY_INFO.location, chips:['Location','Office Hours','Products'] };

      if (matches(msg,['time','hours','office hours','open','close','closed','when']))
        return { text:'🕐 Office Hours:\n\n'+COMPANY_INFO.officeHours+(COMPANY_INFO.closedDays?'\n\n🚫 Closed on: '+COMPANY_INFO.closedDays:''), chips:['Contact Us','Location'] };

      if (matches(msg,['price','prices','cost','rate','how much','kati']))
        return { text:'💰 Prices vary by product, quantity, and market rates.\n\nContact us for latest pricing:\n📞 '+COMPANY_INFO.phone1+(COMPANY_INFO.email?'\n✉️ '+COMPANY_INFO.email:''), chips:['Contact Us','Products'] };

      if (matches(msg,['weight','kg','bag','size','pack'])) {
        var withW = avail.filter(function(p){ return p.weights&&p.weights.length; });
        if (withW.length) return { text:'⚖️ Available weights:\n\n'+withW.map(function(p){ return '• '+p.name+': '+p.weights.join(', '); }).join('\n'), chips:['Products','Prices','Contact Us'] };
        return { text:'Please contact us for available pack sizes.\n📞 '+COMPANY_INFO.phone1, chips:['Contact Us','Products'] };
      }

      if (matches(msg,['about','company','who are you','established','founded']))
        return { text:COMPANY_INFO.name+' was established in '+COMPANY_INFO.established+'. We serve farmers from '+(COMPANY_INFO.shortLocation||COMPANY_INFO.location)+' with quality animal nutrition products and support.', chips:['Products','Location','Contact Us'] };

      if (matches(msg,['thanks','thank you','dhanyabad']))
        return { text:'You are welcome! 🙏 Just ask if you need more help.', chips:['Products','Prices','Contact Us'] };

      return { text:'I can help with:\n• Products & availability\n• Weights & packaging\n• Prices\n• Office hours\n• Location & directions\n• Contact information\n\nWhat would you like to know?', chips:['Products','Location','Contact Us','Office Hours'] };
    }

    function pushMessage(role, text, chips) {
      state.messages.push({ role:role, text:text, chips:chips||[], time:new Date().toISOString() });
      saveState(); renderMessages();
    }

    function sendMessage(text) {
      var value = (text||'').trim();
      if (!value) return;
      pushMessage('user', value, []);
      inputEl.value = '';
      isTyping = true; renderMessages();
      setTimeout(function(){
        isTyping = false;
        var r = getBotResponse(value);
        pushMessage('bot', r.text, r.chips||[]);
      }, 500);
    }

    function refreshChat() {
      state = { isOpen:true, unread:0, messages:[getInitialBotMessage()] };
      isTyping = false; inputEl.value = '';
      saveState(); renderMessages(); updateToggleUi();
      setTimeout(function(){ bodyEl.scrollTop = bodyEl.scrollHeight; inputEl.focus(); }, 40);
    }

    bodyEl.addEventListener('click', function(e){
      var chip = e.target.closest('[data-chip]');
      if (chip) sendMessage(chip.getAttribute('data-chip'));
    });
    toggleButton.addEventListener('click', function(){ setOpen(!state.isOpen); });
    minimizeEl.addEventListener('click', function(){ setOpen(false); });
    refreshEl.addEventListener('click', function(){ refreshChat(); });
    formEl.addEventListener('submit', function(e){ e.preventDefault(); sendMessage(inputEl.value); });

    new MutationObserver(syncDarkMode).observe(document.documentElement, { attributes:true, attributeFilter:['class'] });
    syncDarkMode(); renderMessages(); updateToggleUi();
  })();
</script>
</div>
