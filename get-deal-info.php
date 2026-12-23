<?php

//use Bitrix\Crm\Service\Container;
use Bitrix\Main\DI\ServiceLocator;

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

global $APPLICATION;

$APPLICATION->SetTitle('Демо работы сервиса Битрикс');

//$deal = Container::getInstance()->getFactory(2);

$serviceLocator = ServiceLocator::getInstance();

$crmServiceContainer = $serviceLocator->get('crm.service.container');

$factory = $crmServiceContainer->getFactory(\CCrmOwnerType::Deal);
echo '<pre>';
var_dump($factory->getItem(9)->getData());
echo '</pre>';

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
