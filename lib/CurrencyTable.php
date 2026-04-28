<?php

namespace Vendor\Currency;

use Bitrix\Main\Entity;

class CurrencyTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'b_vendor_currency';
    }

    public static function getMap()
    {
        return [
            new Entity\IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new Entity\StringField('CODE'),
            new Entity\DatetimeField('DATE'),
            new Entity\FloatField('COURSE'),
        ];
    }
}