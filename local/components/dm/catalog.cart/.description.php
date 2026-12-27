<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc as Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = array(
    "NAME" => "Корзина",
    "DESCRIPTION" => "Корзина",
    "ICON" => "/images/icon.gif",
    "PATH" => array(
        "ID" => "dm",
        "CHILD" => array(
            "ID" => "dm.catalog.cart",
        )
    ),
);