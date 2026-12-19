<?php
$usersCount = 8;
?>
<!DOCTYPE html>
<html lang="ky">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кибер-мониторинг | Башкаруу панели</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">⌑</div>
            <h2>КИБЕР-<br>МОНИТОРИНГ</h2>
        </div>

        <nav>
            <a class="active" href="index.php"><span>⌂</span> Башкы бет</a>
            <a href="user_app.php"><span>♟</span> Колдонуучулар</a>
            <a href="cyber.php"><span>▤</span> Сервер</a>
            <a href="cyber_terminal.php"><span>▣</span> Системалык журнал</a>
            <a href="view_memo.php"><span>⚙</span> Жөндөөлөр</a>
        </nav>

        <div class="sidebar-footer">
            <span class="online-dot"></span>
            Система онлайн
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <p class="subtitle">CYBER SECURITY SYSTEM</p>
                <h1>Башкаруу панели</h1>
            </div>
            <div class="system-status">
                <span class="online-dot"></span>
                Системанын абалы:
                <strong>ИШТЕП ЖАТАТ</strong>
            </div>
        </header>

        <section class="cards">

            <div class="card">
                <div class="card-icon">♟</div>
                <div class="card-content">
                    <p>Колдонуучулардын саны</p>
                    <h2><?= $usersCount ?></h2>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">▤</div>
                <div class="card-content">
            <p>Веб-сервер</p>
                    <h2 class="green">ИШТЕП ЖАТАТ</h2>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">&lt;/&gt;</div>
                <div class="card-content">
                    <p>PHP кызматы</p>
                    <h2 class="green">АКТИВДДҮҮ</h2>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">▥</div>
                <div class="card-content">
                    <p>Маалымат базасы</p>
                    <h2 class="green">ТУТАШТЫ</h2>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">♢</div>
                <div class="card-content">
                    <p>Коопсуздук</p>
                    <h2 class="green">КООПСУЗ</h2>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">⌁</div>
                <div class="card-content">
                    <p>Мониторинг</p>
                    <h2 class="green">ИШТЕП ЖАТАТ</h2>
                </div>
            </div>

        </section>

        <section class="bottom-panel">
            <div class="shield">⌑</div>
            <div>
                <h2>Cyber Monitoring</h2>
                <p>Серверди көзөмөлдөө жана системанын коопсуздугун башкаруу</p>
            </div>
            <div class="bottom-badge">SYSTEM ACTIVE</div>
        </section>

        <footer>
            CYBER MONITORING SYSTEM &nbsp; • &nbsp; LINUX SERVER
        </footer>

    </main>
</div>

</body>
</html>
