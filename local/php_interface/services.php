<?php

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\UserTable;
use Otus\Crm\Service\Container;
use Otus\Entity\Main\UserController;
use Otus\Entity\Main\UserRepository;
use Bitrix\Main\Loader;

$sl = ServiceLocator::getInstance();
// Пример 1 - регистрация в лоб
// $sl->addInstance('user.controller', new UserController(new UserRepository(UserTable::class)));
// Пример 2 - независимая регистрация двух готовых объектов
// $userRepository = new UserRepository(UserTable::class);
// $sl->addInstance('user.repository', $userRepository);

$userController = new UserController($sl->get('user.repository'));
$sl->addInstance('user.controller', $userController);

Loader::includeModule('crm');

$sl->addInstanceLazy('crm.service.container', [
    'className' => Container::class
]);
