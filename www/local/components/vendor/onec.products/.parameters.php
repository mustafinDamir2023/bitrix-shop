<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;

Loader::includeModule('iblock');

// Получаем список брендов из инфоблока для выпадающего списка
$arBrandValues = ['' => '(все)'];
$rsProps = CIBlockProperty::GetList([], ['IBLOCK_ID' => 1, 'CODE' => 'BRAND']);
if ($prop = $rsProps->Fetch()) {
    $rsValues = CIBlockPropertyEnum::GetList(
        ['VALUE' => 'ASC'],
        ['IBLOCK_ID' => 1, 'CODE' => 'BRAND']
    );
    while ($val = $rsValues->Fetch()) {
        $arBrandValues[$val['VALUE']] = $val['VALUE'];
    }
}

// Если значений в словаре нет — оставляем поле свободным (пользователь вводит сам)
if (count($arBrandValues) <= 1) {
    $arBrandValues = [];
}

$arComponentParameters = [
    'GROUPS' => [
        'BASE' => ['NAME' => 'Основные настройки'],
        'FILTER' => ['NAME' => 'Фильтрация'],
    ],
    'PARAMETERS' => [
        'IBLOCK_ID' => [
            'PARENT' => 'BASE',
            'NAME' => 'ID инфоблока',
            'TYPE' => 'STRING',
            'DEFAULT' => '1',
        ],
        'PAGE_SIZE' => [
            'PARENT' => 'BASE',
            'NAME' => 'Элементов на странице',
            'TYPE' => 'STRING',
            'DEFAULT' => '10',
        ],
        'BRAND_FILTER' => [
            'PARENT' => 'FILTER',
            'NAME' => 'Фильтр по бренду (пусто = все)',
            'TYPE' => count($arBrandValues) > 1 ? 'LIST' : 'STRING',
            'VALUES' => $arBrandValues,
            'DEFAULT' => '',
            'MULTIPLE' => 'N',
        ],
        'SORT_BY' => [
            'PARENT' => 'BASE',
            'NAME' => 'Сортировка',
            'TYPE' => 'LIST',
            'VALUES' => [
                'NAME' => 'По названию',
                'SORT' => 'По сортировке',
                'ID' => 'По ID',
            ],
            'DEFAULT' => 'NAME',
        ],
    ],
];
