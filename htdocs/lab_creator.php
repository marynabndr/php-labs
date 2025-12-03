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

    <!-- 3 (Головний контент) ЛР4 -->
    <main class="block block3">
   <h2>Створення "Collapse" елементів</h2>
<p>Додайте один або декілька елементів, вказавши заголовок та вміст</p>

<div id="builder-container">
    <div class="collapse-item-builder">
        <input type="text" class="item-title" placeholder="Заголовок елемента">
        <textarea class="item-content" placeholder="Вміст елемента"></textarea>
    </div>
</div>

<button type="button" id="add-item-btn">Додати ще один елемент</button>
<button type="button" id="save-btn">Зберегти набір</button>
<div id="status-message"></div>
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


<script>
document.addEventListener('DOMContentLoaded', function() {

    // Додавання нового поля для елемента
    document.getElementById('add-item-btn').addEventListener('click', function() {
        const container = document.getElementById('builder-container');
        const newItem = document.createElement('div');
        newItem.className = 'collapse-item-builder';
        newItem.innerHTML = `
            <input type="text" class="item-title" placeholder="Заголовок елемента">
            <textarea class="item-content" placeholder="Вміст елемента"></textarea>
        `;
        container.appendChild(newItem);
    });

    // Збереження даних (Завдання 2c)
    document.getElementById('save-btn').addEventListener('click', function() {
        const items = [];
        const builders = document.querySelectorAll('.collapse-item-builder');

        builders.forEach(item => {
            const title = item.querySelector('.item-title').value;
            const content = item.querySelector('.item-content').value;
            if (title && content) { // Зберігаємо, тільки якщо обидва поля заповнені
                items.push({ title: title, content: content });
            }
        });

        const status = document.getElementById('status-message');
        status.textContent = 'Збереження...';

        // Асинхронний запит на сервер (AJAX)
        fetch('save_data.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(items) // Перетворюємо дані в JSON
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                status.textContent = 'Успішно збережено!';
            } else {
                status.textContent = 'Помилка збереження: ' + data.message;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            status.textContent = 'Помилка мережі.';
        });
    });
});
</script>

</body>
</html>