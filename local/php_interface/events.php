<?php

use Bitrix\Main\EventManager;
use Otus\Events\EventHandlerFactory;

$eventManager = EventManager::getInstance();

/**
 * Названия события для ORM-классов, в том числе, для Highload-блоков:
 * Название события которое нужно\ передать во второй аргумент функции addEventHandler сторит по формуле
 * "поле NAME из таблицы b_hlblock_entity" + событие из списка ниже 
 * OnBeforeAdd
 * OnAfterAdd
 * OnBeforeUpdate
 * OnAfterUpdate
 * OnBeforeDelete
 */

// Правило именования событий: <имя_hl_block><имя_события>
$eventManager->addEventHandler('', 'PantoneColorsOnBeforeAdd', [
    '\Otus\Hlblock\Event',
    'onBeforeElementAdd'
]);

$eventManager->addEventHandler('main', 'OnBeforeProlog', [
    '\Otus\Events\Main',
    'beforePrologHandler',
]);

$eventManager->addEventHandler('iblock', 'OnBeforeIblockElementAdd', function (array &$fields) {
    $handler = EventHandlerFactory::create($fields['IBLOCK_ID']);
    $fields = $handler?->onBeforeAdd($fields);
    return $fields;
});

$eventManager->addEventHandlerCompatible('rest', 'OnRestServiceBuildDescription', ['\Otus\Rest\Event', 'onRestServiceBuildDescriptionHandler']);
