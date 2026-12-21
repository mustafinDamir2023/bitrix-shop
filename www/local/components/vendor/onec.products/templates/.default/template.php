<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$currentPage = $APPLICATION->GetCurPage();
?>
<div class="onec-products">
    <h2>Каталог товаров</h2>

    <form class="onec-filter" method="get" action="<?= $currentPage ?>">
        <label>Бренд:
            <select name="brand" onchange="this.form.submit()">
                <option value="">(все бренды)</option>
                <?php foreach ($arResult['BRANDS'] as $brand): ?>
                    <option value="<?= htmlspecialchars($brand) ?>"
                        <?= $arResult['CURRENT_BRAND'] === $brand ? 'selected' : '' ?>>
                        <?= htmlspecialchars($brand) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </form>

    <?php if (empty($arResult['ITEMS'])): ?>
        <p>Товары не найдены</p>
    <?php else: ?>
        <table class="onec-products-table">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Бренд</th>
                    <th>Цена</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($arResult['ITEMS'] as $item): ?>
                    <tr>
                        <td>
                            <b><?= htmlspecialchars($item['NAME']) ?></b><br>
                            <small>Артикул: <?= htmlspecialchars($item['PROPERTY_ARTICLE_VALUE']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($item['PROPERTY_BRAND_VALUE']) ?></td>
                        <td>
                            <?php if ($item['PRICE'] > 0): ?>
                                <span class="price"><?= number_format($item['PRICE'], 2) ?> <?= $item['CURRENCY'] ?></span>
                            <?php else: ?>
                                <span class="no-price">По запросу</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($item['PRICE'] > 0): ?>
                                <a href="/add_to_cart.php?id=<?= $item['ID'] ?>"
                                   class="add-to-cart-btn">В корзину</a>
                            <?php else: ?>
                                <span class="no-stock">Нет в наличии</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($arResult['NAV_RESULT']->NavPageCount > 1): ?>
            <div class="onec-nav">
                <?php
                $nav = $arResult['NAV_RESULT'];
                for ($i = 1; $i <= $nav->NavPageCount; $i++):
                    $url = $currentPage . '?PAGEN_1=' . $i;
                    if ($arResult['CURRENT_BRAND'] !== '') {
                        $url .= '&brand=' . urlencode($arResult['CURRENT_BRAND']);
                    }
                ?>
                    <a href="<?= $url ?>" class="<?= $i === $nav->NavPageNomer ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
.onec-filter { margin: 20px 0; }
.onec-filter select { padding: 6px 12px; font-size: 14px; }
.onec-products-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
.onec-products-table th, .onec-products-table td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
.onec-products-table th { background-color: #f4f4f4; font-weight: bold; }
.price { font-weight: bold; color: #28a745; font-size: 16px; }
.no-price, .no-stock { color: #999; font-size: 13px; }
.add-to-cart-btn {
    display: inline-block;
    padding: 6px 14px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
}
.add-to-cart-btn:hover { background: #0056b3; }
.onec-nav { margin-top: 20px; }
.onec-nav a { display: inline-block; padding: 6px 12px; margin-right: 4px; border: 1px solid #ddd; text-decoration: none; color: #333; }
.onec-nav a.active { background-color: #007bff; color: white; border-color: #007bff; }
</style>