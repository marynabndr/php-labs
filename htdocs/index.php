<?php
$x = "MebliUA"; 
$y = "Якісні меблі для вашого дому"; 

$menu = [
    "index.php" => "Головна",
    "page2.php" => "Каталог",
    "page3.php" => "Акції",
    "page4.php" => "Про нас",
    "page5.php" => "Контакти",
    "lab_viewer.php" => "Часті питання", // Публічна сторінка
    "lab_creator.php" => "Керування FAQ" // "Адмін" сторінка
];

$categories = ["Стільці", "Дивани", "Ліжка", "Шафи", "Столи"];

$mainProduct = [
    "name" => "Кутовий диван 'Комфорт'",
    "desc" => "Зручний диван із сучасним дизайном. Розкладний механізм, гарантія 3 роки.",
    "price" => "23 500 грн",
    "img" => "img/sofa.jpg"
];

$contacts = "м. Київ, вул. Незалежності 10 | Тел.: +380 67 123 45 67 | info@mebli.ua";
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?php echo $x; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">

    <!-- X  -->
    <div class="block-x">
        <h1><?php echo $x; ?></h1>
    </div>

    <!-- 1 (Меню) -->
    <nav class="block block1">
        <ul>
            <?php foreach ($menu as $link => $name): ?>
                <li><a href="<?php echo $link; ?>"><?php echo $name; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- 2 (Категорії) -->
    <aside class="block block2">
        <h3>Категорії</h3>
        <ul>
            <?php foreach ($categories as $cat): ?>
                <li><?php echo $cat; ?></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <!-- 3 (Головний контент) -->
   <main class="block block3">
        <h2><?php echo $mainProduct["name"]; ?></h2>
        
        <div class="lab-control-panel">
            <p><strong>Лабораторна №5:</strong> Симуляція AI-планування кімнати</p>
            <button id="openSimBtn" class="test-drive-btn">🎮 ЗАПУСТИТИ ТЕСТ-ДРАЙВ МЕБЛІВ</button>
            
            <div id="resultsContainer" style="display:none;">
                <h4>Журнал подій (Server vs Client):</h4>
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Подія</th>
                            <th>Час (Local)</th>
                            <th>Час (Server)</th>
                            <th>Різниця</th>
                        </tr>
                    </thead>
                    <tbody id="logsBody"></tbody>
                </table>
            </div>
        </div>
        <img src="<?php echo $mainProduct["img"]; ?>" usemap="#sofaMap" alt="Диван 'Комфорт'">
        <p><?php echo $mainProduct["desc"]; ?></p>
        <p><strong>Ціна: <?php echo $mainProduct["price"]; ?></strong></p>
    </main>

    <!-- 4 (Акційні знижки) -->
    <section class="block block4">
        <h3>Акційні знижки</h3>
        <p>🔥 Тільки цього тижня: знижки до <strong>30%</strong> на дивани та шафи!</p>
        <p>🎁 При покупці від 30 000 грн – безкоштовна доставка по Києву.</p>
    </section>

    <!-- 5 (Графік роботи) -->
    <section class="block block5">
        <h3>Графік роботи магазину</h3>
        <p>🕘 Пн–Пт: 09:00 – 19:00</p>
        <p>🕙 Сб: 10:00 – 17:00</p>
        <p>❌ Нд – вихідний</p>
        <p>Чекаємо на вас у нашому салоні меблів!</p>
    </section>

    <!-- Y -->
    <div class="block-y">
        <h2><?php echo $y; ?></h2>
    </div>

    <!-- 6 (Футер) -->
    <footer class="block block6">
        <p><?php echo $contacts; ?></p>
    </footer>
</div>

<div id="simOverlay" class="overlay">
    <div class="overlay-content">
        <div class="sim-controls">
            <div id="statusMsg" style="font-family: monospace;">Очікування...</div>
            <div>
                <button id="startBtn" class="sim-btn btn-start">Start</button>
                <button id="stopBtn" class="sim-btn btn-stop" style="display:none;">Stop</button>
                <button id="reloadBtn" class="sim-btn btn-reload" style="display:none;">Reload</button>
                <button id="closeBtn" class="sim-btn btn-close">Close & Save</button>
            </div>
        </div>
        
        <div id="room" class="room-area">
            </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
