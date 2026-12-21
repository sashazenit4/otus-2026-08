<?php

namespace Otus\Rest;

use Bitrix\Main\Context;

class OtusTools
{
    public static function getHttpInfo(array $arParams, int $navStart, \CRestServer $server): array
    {
        $request = Context::getCurrent()->getRequest();

        return [
            'arParams' => $arParams,
            'navStart' => $navStart,
            'server' => [
                'methodName' => $server->getMethod(),
                'authData' => $server->getAuthData(),
            ],
            'onlyQuery' => $request->getQueryList(),
            'onlyBody' => $request->getPostList()->toArray(),
            'httpMethod' => strtoupper($_SERVER['REQUEST_METHOD']),
        ];
    }
}
