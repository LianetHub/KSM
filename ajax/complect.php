<?php
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Sale;
use Bitrix\Main\Application;
use Bitrix\Main\Context;

CModule::IncludeModule("iblock");

$basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
$basketItems = $basket->getBasketItems();

$amount = count($basketItems);
if(!$amount) {
    die('Ошибка! Корзина пуста');
}

$arProducts = [];
$arProductIds = [];
$arArtNumbers = [];
foreach ($basketItems as $arCartItem) {
    $productId = $arCartItem->getProductId();
    $productAmount = $arCartItem->getQuantity();
    $arProducts[] = [
        'ID' => $productId,
        'QNT' => $productAmount,
    ];
    $arProductIds[] = $productId;
}

$rsElement = \CIBlockElement::GetList([], ['=ID' => $arProductIds, 'ACTIVE'=>'Y',], false, false, ['ID', 'NAME', 'PROPERTY_VENDOR_CODE', ]);
while ($arElement = $rsElement->GetNext()){
    $arArtNumbers[$arElement['ID']] = $arElement['PROPERTY_VENDOR_CODE_VALUE'];
}

$arProducts = array_map(function($item) use ($arArtNumbers){
    $item['ART'] = $arArtNumbers[$item['ID']];
    return $item;
}, $arProducts);

$json = \Bitrix\Main\Web\Json::encode($arProducts);
$code = md5(time());

$el = new CIBlockElement;
$arLoadProductArray = Array(
    "IBLOCK_SECTION_ID" => false,
    "IBLOCK_ID"      => 16,
    "PROPERTY_VALUES"=> ['DATA' => $json],
    "NAME"           => $code,
    "ACTIVE"         => "Y",
);
$el->Add($arLoadProductArray);

echo 'https://'.Context::getCurrent()->getServer()->getServerName().'/cart/complect/?id='.$code;

