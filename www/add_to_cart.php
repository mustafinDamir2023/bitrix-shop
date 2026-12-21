<?php
define('NOT_CHECK_PERMISSIONS', true);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

\Bitrix\Main\Loader::includeModule('iblock');
\Bitrix\Main\Loader::includeModule('catalog');
\Bitrix\Main\Loader::includeModule('sale');

$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    LocalRedirect('/catalog/');
    die();
}

// 1. Проверяем товар в инфоблоке
$rsElement = \CIBlockElement::GetList(
    [],
    ['ID' => $productId, 'ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'N'],
    false,
    false,
    ['ID', 'NAME', 'IBLOCK_ID']
);
$element = $rsElement->Fetch();
if (!$element) {
    LocalRedirect('/catalog/?error=not_found');
    die();
}

// 2. Базовая цена
$price = \CPrice::GetBasePrice($productId);
if (!$price) {
    LocalRedirect('/catalog/?error=no_price');
    die();
}

// 3. Валюта (подстраховка, если у цены не задана)
$currency = !empty($price['CURRENCY'])
    ? $price['CURRENCY']
    : \Bitrix\Currency\CurrencyManager::getBaseCurrency();

// 4. Fuser — привязка корзины к сессии
$fuserId = \Bitrix\Sale\Fuser::getId();
if (!$fuserId) {
    $fuserId = \Bitrix\Sale\Fuser::set();
}

// 5. Загружаем корзину текущего пользователя
$basket = \Bitrix\Sale\Basket::loadItemsForFUser($fuserId, SITE_ID);

// 6. Ищем, есть ли уже этот товар
$existingItem = null;
foreach ($basket as $item) {
    if ((int)$item->getProductId() === $productId) {
        $existingItem = $item;
        break;
    }
}

if ($existingItem) {
    // ИСПРАВЛЕНО: у BasketItem нет метода setQuantity(), используем setField()
    $existingItem->setField('QUANTITY', $existingItem->getQuantity() + 1);
} else {
    // 7. Создаём позицию через штатный метод Basket::createItem()
    $item = $basket->createItem('catalog', $productId);
    $item->setFields([
        'QUANTITY'     => 1,
        'NAME'         => $element['NAME'],
        'PRICE'        => $price['PRICE'],
        'BASE_PRICE'   => $price['PRICE'],
        'CURRENCY'     => $currency,
        'CUSTOM_PRICE' => 'Y',
    ]);
    $basket->addItem($item);
}

// 8. Сохраняем корзину
$result = $basket->save();
if (!$result->isSuccess()) {
    LocalRedirect('/catalog/?error=' . urlencode(implode('; ', $result->getErrorMessages())));
}

// 9. Редирект в корзину
LocalRedirect('/cart/');