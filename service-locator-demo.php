<?php

use Bitrix\Main\DI\ServiceLocator;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

global $APPLICATION;

$APPLICATION->SetTitle('Установка зависимостей с использованием ServiceLocator');

$sl = ServiceLocator::getInstance();
$controller = $sl->get('user.controller');

echo $controller->getUserInfoByEmail('holinshura@gmail.com');

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
