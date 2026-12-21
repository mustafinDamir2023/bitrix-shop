<?php
namespace Vendor\Onec;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\FloatField;

class ProductTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'vendor_onec_product';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField('ID', ['primary' => true, 'autocomplete' => true]),
            new StringField('XML_ID', ['required' => true]),  // Ключ идемпотентности из 1С
            new StringField('NAME', ['required' => true]),
            new FloatField('PRICE'),
            new IntegerField('QUANTITY'),
        ];
    }
}