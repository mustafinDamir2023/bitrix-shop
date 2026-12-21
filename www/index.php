<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Главная");
?>

<section class="hero">
    <h1>Добро пожаловать в наш магазин</h1>
    <p>Мебель и предметы интерьера от проверенных брендов. Выбирайте, добавляйте в корзину и оформляйте заказ в пару кликов.</p>
    <div class="hero-buttons">
        <a href="/catalog/" class="btn btn-primary">Перейти в каталог</a>
        <a href="/cart/" class="btn btn-outline">Открыть корзину</a>
    </div>
</section>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>