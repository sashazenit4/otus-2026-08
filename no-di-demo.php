<?php

use Otus\Entity\Main\UserRepository;
use Otus\Entity\Main\UserController;
use Bitrix\Main\UserTable;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

global $APPLICATION;

$APPLICATION->SetTitle('Установка зависимостей без DI-контейнера');

$controller = new UserController(
    new UserRepository(
        UserTable::class
    )
);

echo $controller->getUserInfoByEmail('holinshura@gmail.com');

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
