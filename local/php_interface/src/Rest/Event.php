<?php

namespace Otus\Rest;

use Bitrix\Main\Localization\Loc;

Loc::loadMessages('/bitrix/modules/rest/scope.php');
class Event
{
    public static function onRestServiceBuildDescriptionHandler(): array
    {
        return [
            'otus.tools' => [
                'otus.tools.getHttpInfo' => [
                    OtusTools::class,
                    'getHttpInfo'
                ],
            ],
            'otus.book' => [
                'otus.book.add' => [
                    OtusBook::class,
                    'add',
                ],
                \CRestUtil::EVENTS => [
                    'onAfterOtusBookAdd' => [
                        'main',
                        'onAfterOtusBookAdd',
                        [__CLASS__, 'prepareEventData'],
                    ],
                ],
            ],
        ];
    }
}
