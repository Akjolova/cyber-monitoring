
<?php
require_once __DIR__ . '/includes/db.php';

// Коопсуз, алдын ала белгиленген системалык командаларды аткаруу
function getCommand($command) {
    if (!function_exists('shell_exec')) {
        return 'Маалымат жеткиликсиз';
    }
    return trim((string) shell_exec($command . ' 2>/dev/null'));
}

// Кызматтын чыныгы абалын текшерүү
function serviceStatus($service) {
    $status = getCommand('systemctl is-active ' . escapeshellarg($service));
    return $status === 'active';
}

// RAM маалыматы
$mem = @file_get_contents('/proc/meminfo');
$totalRam = 0;
$availableRam = 0;

if ($mem) {
    preg_match('/MemTotal:\s+(\d+)/', $mem, $a);
    preg_match('/MemAvailable:\s+(\d+)/', $mem, $b);
    $totalRam = isset($a[1]) ? (int)$a[1] : 0;
    $availableRam = isset($b[1]) ? (int)$b[1] : 0;
}

$usedRam = $totalRam - $availableRam;
$ramPercent = $totalRam > 0 ? round($usedRam / $totalRam * 100) : 0;

// CPU жүктөмү
$load = sys_getloadavg();
$cpuLoad = $load ? round($load[0], 2) : 0;

// Сервердин иштөө убактысы
$uptimeSeconds = (int) floatval(@file_get_contents('/proc/uptime'));
$uptime = floor($uptimeSeconds / 86400) . ' күн, ' .
          floor(($uptimeSeconds % 86400) / 3600) . ' саат';

// Кызматтар
$nginx = serviceStatus('nginx');
$phpFpm = serviceStatus('php8.5-fpm');
$mysql = serviceStatus('mysql');

// Версиялар
$nginxVersion = getCommand('nginx -v');
$phpVersion = PHP_VERSION;
$phpHandler = PHP_SAPI;

try {
    $mysqlVersion = $pdo->query('SELECT VERSION()')->fetchColumn();
    $usersCount = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $dbConnected = true;
} catch (Throwable $e) {
    $mysqlVersion = 'Жеткиликсиз';
    $usersCount = 0;
    $dbConnected = false;
}

$linuxVersion = getCommand('lsb_release -ds');
$linuxKernel = php_uname('r');

function statusText($active) {
    return $active ? 'Иштеп жатат' : 'Өчүк';
}

function statusClass($active) {
    return $active ? 'online' : 'offline';
}
?>
<!DOCTYPE html>
<html lang="ky">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cyber Monitoring | Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard">

<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">◇</div>
        <div>
            <h2>Кибер-<br>Мониторинг</h2>
            <small>Linux · DevOps · Security</small>
        </div>
    </div>

    <nav>
        <a class="active" href="dashboard.php#home">⌂ <span>Главная</span></a>
        <a href="#monitoring">▥ <span>Мониторинг</span></a>
        <a href="#services">▱ <span>Сервисы</span></a>
        <a href="#system">▣ <span>Система</span></a>
        <a href="#events">☷ <span>События</span></a>
        <a href="#settings">⚙ <span>Настройки</span></a>
    </nav>

    <div class="sidebar-footer">
        <span class="pulse"></span> Cyber Monitoring
    </div>
</aside>

<main class="main-content" id="home">

<header class="topbar">
    <div>
        <h1>Кибер-Мониторинг</h1>
        <p>Панель мониторинга Linux-сервера</p>
    </div>
    <div class="profile">
        <span><?= date('d.m.Y H:i') ?></span>
        <div class="avatar">KM</div>
    </div>
</header>

<section class="service-grid" id="services">

    <article class="service-card">
        <div class="service-icon nginx-icon">N</div>
        <div class="service-info">
            <h3>Nginx</h3>
            <p>Web Server</p>
        </div>
        <span class="status <?= statusClass($nginx) ?>">
            <?= statusText($nginx) ?>
        </span>
        <div class="tooltip">
            <h3>Nginx веб-сервери</h3>
            <p>Версия: <?= htmlspecialchars($nginxVersion) ?></p>
            <p>Кызматы: <?= statusText($nginx) ?></p>
            <p>HTTP: 80-порт</p>
        </div>
    </article>

    <article class="service-card">
        <div class="service-icon php-icon">php</div>
        <div class="service-info">
            <h3>PHP</h3>
            <p>PHP-FPM</p>
        </div>
        <span class="status <?= statusClass($phpFpm) ?>">
            <?= statusText($phpFpm) ?>
        </span>
        <div class="tooltip">
            <h3>PHP / PHP-FPM</h3>
            <p>Версия PHP: <?= htmlspecialchars($phpVersion) ?></p>
            <p>PHP-FPM: <?= statusText($phpFpm) ?></p>
            <p>Обработчик: <?= htmlspecialchars($phpHandler) ?></p>
            <p>RAM сервера: <?= round($totalRam / 1024 / 1024, 2) ?> GB</p>
        </div>
    </article>

    <article class="service-card">
        <div class="service-icon mysql-icon">▱</div>
        <div class="service-info">
            <h3>MySQL</h3>
            <p>Database · TCP 3306</p>
        </div>
        <span class="status <?= statusClass($mysql && $dbConnected) ?>">
            <?= $mysql && $dbConnected ? 'Порт открыт' : 'Өчүк' ?>
        </span>
        <div class="tooltip">
            <h3>MySQL маалымат базасы</h3>
            <p>Версия: <?= htmlspecialchars((string)$mysqlVersion) ?></p>
            <p>Кызматы: <?= statusText($mysql) ?></p>
            <p>Базага байланыш: <?= $dbConnected ? 'Ийгиликтүү' : 'Жок' ?></p>
            <p>Колдонуучулар: <?= $usersCount ?></p>
            <p>Порт: 3306</p>
        </div>
    </article>

    <article class="service-card">
        <div class="service-icon linux-icon">●</div>
        <div class="service-info">
            <h3>Linux</h3>
            <p>Linux Server</p>
        </div>
        <span class="status online">Online</span>
        <div class="tooltip">
            <h3>Linux сервери</h3>
            <p>Система: <?= htmlspecialchars($linuxVersion ?: 'Ubuntu') ?></p>
            <p>Kernel: <?= htmlspecialchars($linuxKernel) ?></p>
            <p>Иштөө убактысы: <?= htmlspecialchars($uptime) ?></p>
            <p>CPU Load: <?= $cpuLoad ?></p>
            <p>RAM колдонулушу: <?= $ramPercent ?>%</p>
        </div>
    </article>

</section>

<section class="content-grid" id="monitoring">

    <div class="panel events-panel" id="events">
        <div class="panel-heading">
            <h2>☷ Акыркы окуялар</h2>
            <span class="live-label">LIVE</span>
        </div>
        <div class="event-item">
            <span class="event-dot"></span>
            <span><?= date('H:i:s') ?> — Система текшерилди</span>
        </div>
        <div class="event-item">
            <span class="event-dot"></span>
            <span>Nginx: <?= statusText($nginx) ?></span>
        </div>
        <div class="event-item">
            <span class="event-dot"></span>
            <span>PHP-FPM: <?= statusText($phpFpm) ?></span>
        </div>
        <div class="event-item">
            <span class="event-dot"></span>
            <span>MySQL: <?= statusText($mysql && $dbConnected) ?></span>
        </div>
        <div class="event-item">
            <span class="event-dot"></span>
            <span>Маалымат базасында <?= $usersCount ?> колдонуучу бар</span>
        </div>
    </div>

    <div class="panel actions-panel">
        <h2>ϟ Тез аракеттер</h2>
        <div class="actions-grid">
            <button onclick="location.reload()">↻ Обновить статус</button>
            <button onclick="window.print()">▤ Скачать отчёт</button>
            <button onclick="location.href='?check=services'">▱ Проверить сервисы</button>
            <button onclick="location.href='#system'">▣ Данные системы</button>
        </div>
    </div>

</section>

<section class="system-panel panel" id="system">
    <h2>Маалымат системасы</h2>
    <div class="system-grid">
        <div><span>Колдонуучулар</span><strong><?= $usersCount ?></strong></div>
        <div><span>CPU Load Average</span><strong><?= $cpuLoad ?></strong></div>
        <div><span>RAM колдонулушу</span><strong><?= $ramPercent ?>%</strong></div>
        <div><span>Сервердин иштөө убактысы</span><strong><?= htmlspecialchars($uptime) ?></strong></div>
    </div>
</section>

<footer>CYBER MONITORING SYSTEM · UBUNTU LINUX</footer>

</main>
</div>
</body>
</html>
