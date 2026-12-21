<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

\Bitrix\Main\Loader::includeModule('iblock');
\Bitrix\Main\Loader::includeModule('catalog');

class COnecProductsComponent extends CBitrixComponent
{
    public function executeComponent(): void
    {
        $iblockId = (int)($this->arParams['IBLOCK_ID'] ?? 2) ?: 2;
        $pageSize = max(1, (int)($this->arParams['PAGE_SIZE'] ?? 10));
        $brandFilter = trim((string)($this->arParams['BRAND_FILTER'] ?? ''));
        $sortBy = ($this->arParams['SORT_BY'] ?? 'NAME') ?: 'NAME';

        $brandFromGet = trim((string)($_GET['brand'] ?? ''));
        if ($brandFromGet !== '') {
            $brandFilter = $brandFromGet;
        }

        $this->arResult['BRANDS'] = $this->getUniqueBrands($iblockId);

        $filter = [
            'IBLOCK_ID' => $iblockId,
            'ACTIVE' => 'Y',
            'CHECK_PERMISSIONS' => 'N',
        ];
        if ($brandFilter !== '') {
            $filter['PROPERTY_BRAND'] = $brandFilter;
        }

        $res = \CIBlockElement::GetList(
            [$sortBy => 'ASC'],
            $filter,
            false,
            false,
            ['ID', 'NAME', 'XML_ID', 'PROPERTY_ARTICLE', 'PROPERTY_BRAND']
        );

        $res->NavStart($pageSize);

        $this->arResult['ITEMS'] = [];
        while ($item = $res->Fetch()) {
            $dbPrice = \CPrice::GetBasePrice($item['ID']);
            $item['PRICE'] = $dbPrice ? (float)$dbPrice['PRICE'] : 0;
            $item['CURRENCY'] = $dbPrice ? $dbPrice['CURRENCY'] : 'RUB';
            $this->arResult['ITEMS'][] = $item;
        }

        $this->arResult['NAV_RESULT'] = $res;
        $this->arResult['CURRENT_BRAND'] = $brandFilter;
        $this->includeComponentTemplate();
    }

    private function getUniqueBrands(int $iblockId): array
    {
        $brands = [];
        $res = \CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'N', '!PROPERTY_BRAND' => false],
            false, false, ['PROPERTY_BRAND']
        );
        while ($row = $res->Fetch()) {
            $brand = $row['PROPERTY_BRAND_VALUE'];
            if ($brand !== '' && !isset($brands[$brand])) {
                $brands[$brand] = $brand;
            }
        }
        asort($brands);
        return $brands;
    }
}