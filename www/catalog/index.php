<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Каталог");
?>

<h1>О нас</h1>
<p>Мы делаем сайты на Битрикс.</p>

<?php
$APPLICATION->IncludeComponent(
    "vendor:onec.products",
    ".default",
    [
        "IBLOCK_ID" => 2,
        "PAGE_SIZE" => 10,
        "SORT_BY" => "NAME",
        "BRAND_FILTER" => "",
    ]
);
?>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
