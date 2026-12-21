<?php

namespace Otus\Crm\Agent;

use Bitrix\Crm\Service\Container;
use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;

class Deal
{
    public static function cleanOldItems(int $days): string
    {
        Loader::includeModule('crm');
        $dealOwnerTypeId = \CCrmOwnerType::Deal;
        $dealFactory = Container::getInstance()->getFactory($dealOwnerTypeId);
        $currentDate = new DateTime();
        $substractedDate = $currentDate->add("-{$days} days");
        $items = $dealFactory->getItems([
            'filter' => [
                '<DATE_CREATE' => $substractedDate->format('d.m.Y H:I:s'),
                '=STAGE_ID' => 'NEW',
            ],
            'select' => ['ID'],
        ]);

        foreach ($items as $item) {
            $item->delete();
        }

        return "\Otus\Crm\Agent\Deal::cleanOldItems({$days});";
    }
}
