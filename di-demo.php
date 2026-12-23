<?php

use Otus\Entity\Main\UserController;
use Otus\DI\Container;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

global $APPLICATION;

$APPLICATION->SetTitle('Установка зависимостей с использованием DI-контейнера');

$container = new Container();
$controller = $container->get(UserController::class);

echo $controller->getUserInfoByEmail('holinshura@gmail.com');

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
