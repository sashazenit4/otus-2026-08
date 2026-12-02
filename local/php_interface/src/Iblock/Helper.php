<?php

namespace Otus\Iblock;

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;

class Helper
{
    public static function getIblockIdByCode(?string $code): ?int
    {
        if (!Loader::includeModule('iblock')) {
            return null;
        }

        return IblockTable::getList([
            'filter' => [
                '=CODE' => $code,
            ],
        ])->fetch()['ID'];
    }

    public static function getIblockCodeById(?int $id): ?string
    {
        if (!Loader::includeModule('iblock')) {
            return null;
        }

        return IblockTable::getList([
            'filter' => [
                '=ID' => $id,
            ],
        ])->fetch()['CODE'];
    }

    public static function clearIblockCode(?string $iblockCode): ?string
    {
        $iblockCode = str_replace('_', '', $iblockCode);
        $iblockCode = str_replace('.', '', $iblockCode);
        $iblockCode = str_replace(',', '', $iblockCode);
        $iblockCode = str_replace(';', '', $iblockCode);
        $iblockCode = str_replace('/', '', $iblockCode);

        return $iblockCode;
    }
}
