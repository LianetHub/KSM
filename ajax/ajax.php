<?php
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
CModule::IncludeModule("catalog");
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

use Bitrix\Sale;

$request = \Bitrix\Main\Context::getCurrent()->getRequest();
$input_data = file_get_contents("php://input");
$request = json_decode($input_data, true);

$basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
$basketItems = $basket->getBasketItems();

switch ($request['command']) {
    case 'add':
        $product_id = $request['id'];
        $quantity = 1;

        $arFilter = array("=ID" => $product_id, "ACTIVE" => "Y");
        $arProduct = CIBlockElement::GetList(array('SORT' => 'ASC'), $arFilter, false, false, ['ID', 'NAME'])->GetNext();
        if (!$arProduct['ID']):
            echo json_encode(['error' => 'Товар не найден']);
            die;
        endif;
        $price = CPrice::GetBasePrice($arProduct['ID'])['PRICE'];

        $is_exists = false;
        foreach ($basketItems as $arItem) {
            $product_id = $arItem->getProductId();
            if($arProduct['ID'] == $product_id) {
                $is_exists = true;
                break;
            }
        }

        if(!$is_exists) {
            $fields = [
                'PRODUCT_ID' => $arProduct['ID'], // ID товара, обязательно
                'QUANTITY' => $quantity, // количество, обязательно
                'PROPS' => [
                ],
            ];

            $r = Bitrix\Catalog\Product\Basket::addProduct($fields);
        }
        break;
    case 'remove':
        $id = (int)$request['id'];
        $cart_id = false;
        foreach ($basketItems as $arItem) {
            $product_id = $arItem->getProductId();
            if($product_id == $id) {
                $cart_id = $arItem->getId();
                break;
            }
        }
        if($cart_id):
            CSaleBasket::Delete($cart_id);
        endif;
        break;
}

$basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
//$total_amount = (int)array_sum($basket->getQuantityList());
$total_amount = (int)count($basket->getQuantityList());

echo \Bitrix\Main\Web\Json::encode(['amount' => $total_amount]);