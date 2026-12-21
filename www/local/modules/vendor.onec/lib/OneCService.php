<?php
namespace Vendor\Onec;

use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Loader;

class OneCService
{
    private string $baseUrl;
    private int $iblockId;
    private string $currency;

    public function __construct()
    {
        $this->baseUrl = 'https://dummyjson.com/products?limit=30&skip=0';
        $this->iblockId = 2;
        $this->currency = 'RUB';
    }

    public function syncProducts(): int
    {
        Loader::includeModule('iblock');
        Loader::includeModule('catalog');

        $items = $this->fetchProducts();
        $count = 0;

        foreach ($items as $item) {
            $elementId = $this->upsertProduct($item);
            if ($elementId) {
                $this->syncCatalogData($elementId, $item);
                $count++;
            }
        }

        return $count;
    }

    private function fetchProducts(): array
    {
        $http = new HttpClient();
        $body = $http->get($this->baseUrl);
        
        $data = json_decode($body, true);
        if (!isset($data['products'])) {
            throw new \RuntimeException('Ошибка парсинга JSON от 1С');
        }
        return $data['products'];
    }

    private function upsertProduct(array $item): ?int
    {
        $xmlId = (string)($item['id'] ?? '');
        if ($xmlId === '') return null;

        $existing = \CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => $this->iblockId, 'XML_ID' => $xmlId],
            false,
            false,
            ['ID']
        )->Fetch();

        $fields = [
            'IBLOCK_ID' => $this->iblockId,
            'NAME' => (string)($item['title'] ?? 'Без названия'),
            'ACTIVE' => 'Y',
            'XML_ID' => $xmlId,
            'PROPERTY_VALUES' => [
                'ARTICLE' => (string)($item['sku'] ?? ''),
                'BRAND' => (string)($item['brand'] ?? ''),
            ],
        ];

        $el = new \CIBlockElement();
        
        if ($existing) {
            $el->Update($existing['ID'], $fields);
            return (int)$existing['ID'];
        } else {
            $newId = $el->Add($fields);
            return $newId ? (int)$newId : null;
        }
    }

    private function syncCatalogData(int $elementId, array $item): void
    {
        $price = (float)($item['price'] ?? 0);
        $stock = (int)($item['stock'] ?? 0);

        // 1. Убеждаемся, что запись товара в каталоге существует
        $rsProduct = \CCatalogProduct::GetList([], ['ID' => $elementId]);
        if (!$rsProduct->Fetch()) {
            \CCatalogProduct::Add([
                'ID' => $elementId,
                'QUANTITY' => $stock,
                'QUANTITY_TRACE' => 'Y',
                'CAN_BUY_ZERO' => 'N',
            ]);
        } else {
            \CCatalogProduct::Update($elementId, [
                'QUANTITY' => $stock,
            ]);
        }

        // 2. Работаем с ценой через CPrice
        if ($price > 0) {
            // Проверяем, есть ли уже базовая цена (CATALOG_GROUP_ID = 1)
            $dbPrice = \CPrice::GetList([], [
                'PRODUCT_ID' => $elementId,
                'CATALOG_GROUP_ID' => 1,
            ]);
            $arPrice = $dbPrice->Fetch();

            if ($arPrice) {
                // Обновляем существующую цену
                \CPrice::Update($arPrice['ID'], [
                    'PRICE' => $price,
                    'CURRENCY' => $this->currency,
                ]);
            } else {
                // Добавляем новую цену
                \CPrice::Add([
                    'PRODUCT_ID' => $elementId,
                    'CATALOG_GROUP_ID' => 1,
                    'PRICE' => $price,
                    'CURRENCY' => $this->currency,
                ]);
            }
        }
    }
}
