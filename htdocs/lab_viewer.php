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
    <h2>Згенерований "Collapse"</h2>
    <p>Дані завантажуються з сервера асинхронно.</p>

    <div id="collapse-container">
    <p>Завантаження даних...</p>
    </div>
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

    const container = document.getElementById('collapse-container');
    let currentDataSignature = ''; 

    // Функція, яка "малює" HTML на основі даних
    function renderCollapse(items) {
        // Очищуємо контейнер перед рендерингом
        container.innerHTML = ''; 

        if (!items || items.length === 0) {
            container.innerHTML = '<p>Немає елементів для відображення.</p>';
            return;
        }

        items.forEach((item, index) => {
            // 1. Створюємо HTML-елементи
            const button = document.createElement('button');
            button.className = 'collapse-toggle';
            button.textContent = item.title;
            // Додаємо data-атрибут для зв'язку з контентом
            button.setAttribute('data-target', 'collapse-' + index); 

            const content = document.createElement('div');
            content.className = 'collapse-content';
            content.id = 'collapse-' + index;
            content.innerHTML = `<p>${item.content.replace(/\n/g, '<br>')}</p>`; // 
            content.style.display = 'none'; // Ховаємо контент за замовчуванням

            // Додаємо елементи на сторінку
            container.appendChild(button);
            container.appendChild(content);

    
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const targetContent = document.getElementById(targetId);

                if (targetContent.style.display === 'none') {
                    targetContent.style.display = 'block';
                    this.classList.add('active'); 
                } else {
                    targetContent.style.display = 'none';
                    this.classList.remove('active'); 
                }
            });
        });
    }

    // Функція для завантаження даних та перевірки змін
    function fetchData() {
        // Додаємо ?t=... щоб уникнути кешування даних браузером
        fetch('data.json?t=' + new Date().getTime())
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text(); 
            })
            .then(textData => {
                // Перевіряємо, чи змінився вміст файлу
                if (textData !== currentDataSignature) {
                    console.log('Дані оновлено. Рендеримо...');
                    currentDataSignature = textData; 

                    const jsonData = JSON.parse(textData); // Парсимо JSON
                    renderCollapse(jsonData); // Передаємо дані на рендеринг
                } else {
                    // console.log('Дані не змінились.'); // для дебагінгу
                }
            })
            .catch(error => {
                console.error('Помилка завантаження даних:', error);
                container.innerHTML = '<p>Помилка завантаження даних. Можливо, файл data.json ще не створено.</p>';
            });
    }

    fetchData(); 

    //  Встановлюємо періодичну перевірку 
    setInterval(fetchData, 5000); 

});
</script>


</body>
</html>