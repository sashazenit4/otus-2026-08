<?php

use Otus\Entity\Main\UserController;
use Otus\DI\AutoWiringContainer;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

global $APPLICATION;

$APPLICATION->SetTitle('Установка зависимостей с использованием связывающего автоматически DI-контейнера');

$container = new AutoWiringContainer();
$controller = $container->get(UserController::class);

echo $controller->getUserInfoByEmail('holinshura@gmail.com');

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
