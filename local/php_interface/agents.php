<?php

use Bitrix\Main\Diag\Debug;

function logDateTimeAgent(): string
{
    $currentDateTime = new \DateTime();
    Debug::dumpToFile($currentDateTime->format('d.m.Y H:i:s'));
    return "logDateTimeAgent();";
}
