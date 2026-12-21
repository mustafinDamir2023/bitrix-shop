<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Корзина");
?>

<h1>Корзина</h1>

<?php
$APPLICATION->IncludeComponent(
    "bitrix:sale.basket.basket",
    ".default",
    [
        "COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
        "COLUMNS_LIST" => ["NAME", "PRICE", "QUANTITY", "SUM", "DELETE"],
        "PATH_TO_ORDER" => "/cart/order.php",
        "HIDE_COUPON" => "N",
        "QUANTITY_FLOAT" => "N",
        "PRICE_VAT_SHOW_VALUE" => "N",
        "SET_TITLE" => "Y",
        "AJAX_MODE" => "N",
        "AUTO_CALCULATE" => "Y",
    ]
);
?>

<p><a href="/about/">← Вернуться в каталог</a></p>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
