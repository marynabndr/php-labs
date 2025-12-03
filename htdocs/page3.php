<?php
$x = "MebliUA - Акції";
$y = "Спеціальні пропозиції";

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

$promotions = [
    ["Знижка 30% на дивани", "Діє до 30.11.2023"],
    ["Безкоштовна доставка", "При покупці від 15 000 грн"],
    ["Подарунок при покупці", "Набір подушек у подарунок"]
];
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
    <div class="block-x"><h1><?php echo $x; ?></h1></div>

    <nav class="block block1">
        <ul>
            <?php foreach ($menu as $link => $name): ?>
                <li><a href="<?php echo $link; ?>"><?php echo $name; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <aside class="block block2">
        <h3>Категорії</h3>
        <ul>
            <?php foreach ($categories as $cat): ?>
                <li><?php echo $cat; ?></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <main class="block block3">
        <h2>Акційні пропозиції</h2>
        <ul>
            <?php foreach ($promotions as $promo): ?>
                <li><strong><?php echo $promo[0]; ?></strong> - <?php echo $promo[1]; ?></li>
            <?php endforeach; ?>
        </ul>
        <p>Акції діють для всіх клієнтів нашого магазину.</p>
        <p>Знижки не поєднуються з іншими акційними пропозиціями.</p>
    </main>

    <section class="block block4">
        <h3>Акційні знижки</h3>
        <p>🔥 Тільки цього тижня: знижки до <strong>30%</strong> на дивани та шафи!</p>
        <p>🎁 При покупці від 30 000 грн – безкоштовна доставка по Києву.</p>
    </section>

    <section class="block block5">
        <h3>Графік роботи магазину</h3>
        <p>🕘 Пн–Пт: 09:00 – 19:00</p>
        <p>🕙 Сб: 10:00 – 17:00</p>
        <p>❌ Нд – вихідний</p>
        <p>Чекаємо на вас у нашому салоні меблів!</p>
    </section>

    <div class="block-y"><h2><?php echo $y; ?></h2></div>
    <footer class="block block6">
        <p><?php echo $contacts; ?></p>
    </footer>
</div>
</body>
</html>