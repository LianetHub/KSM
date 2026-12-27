<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main;
use Bitrix\Main\Entity;
use Bitrix\Sale;
use \Bitrix\Main\Application;
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Loader;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;
use Bitrix\Main\Context;

CModule::IncludeModule("iblock");
CModule::IncludeModule("highloadblock");
CModule::IncludeModule("catalog");
CModule::IncludeModule("sale");

function spellcount_text($num, $one, $two, $many)
{
    if ($num % 10 == 1 && $num % 100 != 11) {
        return $one;
    } elseif ($num % 10 >= 2 && $num % 10 <= 4 && ($num % 100 < 10 || $num % 100 >= 20)) {
        return $two;
    } else {
        return $many;
    }
}

function setPrice($PRODUCT_ID, $PRICE_TYPE_ID, $PRICE) {
    $arFields = Array(
        "PRODUCT_ID" => $PRODUCT_ID,
        "CATALOG_GROUP_ID" => $PRICE_TYPE_ID,
        "PRICE" => $PRICE,
        "CURRENCY" => "RUB",
    );
    $res = CPrice::GetList(
        array(),
        array(
            "PRODUCT_ID" => $PRODUCT_ID,
            "CATALOG_GROUP_ID" => $PRICE_TYPE_ID
        )
    );
    if ($arr = $res->Fetch())
    {
        CPrice::Update($arr["ID"], $arFields);
    }
    else
    {
        CPrice::Add($arFields);
    }
}

function setStore($PRODUCT_ID, $STORE_ID, $AMOUNT) {
    CCatalogProduct::add(array('ID' => $PRODUCT_ID, 'QUANTITY' => $AMOUNT));
}

function RegisterUser(array $arInputFields) {
    $user = new CUser;

    $GeneratedPASS = '123456';

    $arFields = Array(
        "PERSONAL_PHONE"    => $arInputFields['PERSONAL_PHONE'],
        "LOGIN"             => 'user_'.time()/*NormalizePhone($arInputFields['PERSONAL_PHONE'])*/,
        "ACTIVE"            => $arInputFields['ACTIVE'] ? $arInputFields['ACTIVE'] : "N",
        "GROUP_ID"          => $arInputFields['GROUP_ID'],
        "PASSWORD"          => $GeneratedPASS,
        "CONFIRM_PASSWORD"  => $GeneratedPASS,
    );

    $User_ID = $user->Add($arFields);
    if( intval($User_ID) > 0 )
        return $User_ID;
    else
        return ['ERROR' => $user->LAST_ERROR];

}

/**
 * Добавляем свойство к заказу
 */
function addPropetyToOrder( $ORDER_ID, $ORDER_PROPS_ID, $NAME, $VALUE ){
    $rsVals = CSaleOrderPropsValue::GetList(array("SORT" => "ASC"), array("ORDER_ID" => $ORDER_ID, "ORDER_PROPS_ID" => $ORDER_PROPS_ID));
    if ($arVals = $rsVals->Fetch()){
        CSaleOrderPropsValue::Update($arVals['ID'], array("VALUE"=>$VALUE));
    }else{
        $arFields = array(
            "ORDER_ID" => $ORDER_ID,
            "ORDER_PROPS_ID" => $ORDER_PROPS_ID,
            "NAME"=>$NAME,
            "VALUE" => $VALUE);
        CSaleOrderPropsValue::Add($arFields);
    }
}

/**
 * Добавляем заказ
 */
function addOrder($data)
{
    $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
    $total_amount = (int)count($basket->getQuantityList());

    if ($total_amount > 0) {
        global $USER;
        if ($USER->IsAuthorized()) {
            $user_id = IntVal($USER->GetID());
        } else {
            $user_id = RegisterUser([
                'PERSONAL_PHONE' => $data['custom_phone'],
                'ACTIVE' => 'Y',
                'GROUP_ID' => 5,
            ]);
        }


        $arFields = array(
            "LID" => SITE_ID,
            "PERSON_TYPE_ID" => 1,
            "PAYED" => "N",
            "CANCELED" => "N",
            "STATUS_ID" => "N",
            "USER_ID" => $user_id,
            "PRICE" => 0,
            "CURRENCY" => "RUB",
        );

        $ORDER_ID = CSaleOrder::Add($arFields);
        $ORDER_ID = IntVal($ORDER_ID);

        addPropetyToOrder($ORDER_ID, 1, "Ф.И.О.", $data['custom_name']);
        addPropetyToOrder($ORDER_ID, 2, "E-Mail", $data['custom_email']);
        addPropetyToOrder($ORDER_ID, 3, "Телефон", $data['custom_phone']);

        CSaleBasket::OrderBasket($ORDER_ID, $_SESSION["SALE_USER_ID"], SITE_ID);

        return $ORDER_ID;
    }
    return false;
}
/**
 * отправляем заказ на EMAIL
 */
function sendOrder($ORDER_ID)
{
    // отправляем письмо по заказу
    $order = Sale\Order::load($ORDER_ID);
    $ev_order_id = $order->getId();
    $ev_order_date = $order->getDateInsert()->toString();
    $propertyCollection = $order->getPropertyCollection();
    $ev_order_price = $order->getPrice();

    $strCustomOrderList = '<table cellpadding="5" cellspacing="0" width="100%" border="1">';
    $strCustomOrderList .= '<tr><th>Наименование товара</th><th nowrap>Кол-во</th><th>Стоимость</th><th>Общая стоимость</th></tr>';
    $basket = $order->getBasket();
    $arResult['BasketItems'] = $basket->getBasketItems();
    foreach ($arResult['BasketItems'] as $arProps):
        $product_id = $arProps->getProductId();
        $rsElement = \CIBlockElement::GetList([], ['IBLOCK'=>10, 'ACTIVE'=>'Y', '=ID'=>$product_id], false, array(), ['ID', 'NAME', 'CATALOG_PRICE_1',]);
        $arElement = $rsElement->GetNext();
        $product_name = $arProps->getField('NAME');

        $summ = $arProps->getQuantity() * $arProps->getPrice();
        $strCustomOrderList .= "<tr><td>" . $product_name . "</td><td align=\"center\">" . $arProps->getQuantity() . "</td><td align=\"center\">" . $arProps->getPrice() . "</td><td align=\"center\">" . $summ . "</td><tr>";

    endforeach;
    $strCustomOrderList .= "</table>";

    $arFields = [
        'ORDER_ID' => $ev_order_id,
        'ORDER_DATE' => $ev_order_date,
        'ORDER_TABLE_ITEMS' => $strCustomOrderList,
    ];

    $fio = ""; $phone = ""; $email = "";
    foreach ($propertyCollection as $popertyObj) {
        if ($popertyObj->getField('CODE') == "PHONE") {
            $phone = htmlspecialchars($popertyObj->getValue());
        }
        if ($popertyObj->getField('CODE') == "FIO") {
            $fio = htmlspecialchars($popertyObj->getValue());
        }
        if ($popertyObj->getField('CODE') == "EMAIL") {
            $email = htmlspecialchars($popertyObj->getValue());
        }
    }
    //-- добавляем новые поля в массив результатов
    $arFields["PHONE"] = $phone;
    $arFields["FIO"] = $fio;
    $arFields["EMAIL"] = $email;
    $arFields["EMAIL_CLIENT"] = $email;

    $delivery = '';
    $arFields["DELIVERY"] = $delivery;

    $payment = '';
    $arFields["PAYMENT"] = $payment;

    CEvent::SendImmediate("NEW_ORDER_CUSTOM", SITE_ID, $arFields, "N");
}
function splitNameAndUnit($inputString) {
    // Находим позицию последней запятой
    $lastCommaPos = strrpos($inputString, ',');

    if ($lastCommaPos === false) {
        // Если запятых нет, вся строка — это название, единицы нет
        return [
            'name' => trim($inputString),
            'unit' => ''
        ];
    }

    // Разделяем строку на название (всё до последней запятой) и единицу (после)
    $name = trim(substr($inputString, 0, $lastCommaPos));
    $unit = trim(substr($inputString, $lastCommaPos + 1));
    //$unit = str_replace('&nbsp;', '', $unit);

    // Перед % не ставим пробел
    if($unit != '%') {
        $unit = ' '.trim($unit);
    }
    $unit = str_replace('м2', 'м²', $unit);

    return [
        'name' => $name,
        'unit' => $unit
    ];
}
function getLastFiveChars($inputString) {
    // Проверяем, что строка не пустая
    if (empty($inputString)) {
        return '';
    }

    // Получаем длину строки
    $length = strlen($inputString);

    // Если строка короче 5 символов, возвращаем её целиком
    if ($length <= 5) {
        return $inputString;
    }

    // Возвращаем последние 5 символов
    return substr($inputString, -5);
}
function manageTitle($title)
{
    $title = str_replace("Цвет 1", "Цвет", $title);
    return $title;
}

function modifyChars($params)
{
    $arChars = array_filter($params['UF_CHARS'],
        function ($arCharCode) use ($params) {
            $arProp = $params['DISPLAY_PROPERTIES'][$arCharCode];
            $valueToTest = $arProp["DISPLAY_VALUE"];
            if(empty($valueToTest)) $valueToTest = $arProp["VALUE"];

            return !empty($valueToTest);
        }
    );

    if($params['VID']) {
        //клинкерная
        if ($params['VID'] != 'eea5988f-8fa1-11f0-b886-ac1f6b36f7d7') {
            $toRemove = ['RAZMER_MM', 'VES_KG', 'SHTUK_V_M', 'KOL_VO_NA_PODDONE_SHT',];
            $arChars = array_values(array_diff($arChars, $toRemove));
        }
        //минеральные
        if ($params['VID'] != 'eea598b1-8fa1-11f0-b886-ac1f6b36f7d7') {
            $toRemove = ['KOL_VO_NA_PODDONE_M2',];
            $arChars = array_values(array_diff($arChars, $toRemove));
        }
    }

    return $arChars;
}
/**
 * Проверяет активен ли элемент инфоблока по ID
 * @param int $elementId ID элемента
 * @param int $iblockId ID инфоблока (опционально)
 * @return bool
 * @throws \Bitrix\Main\LoaderException
 */
function isElementActive(int $elementId, int $iblockId = 0): bool
{
    if (!Loader::includeModule('iblock')) {
        return false;
    }

    $filter = [
        'ID' => $elementId,
        'ACTIVE' => 'Y',
    ];

    if ($iblockId > 0) {
        $filter['IBLOCK_ID'] = $iblockId;
    }

    $element = \CIBlockElement::GetList(
        [],
        $filter,
        false,
        false,
        ['ID']
    )->Fetch();

    return !empty($element);
}
function modifyCharValue($string, $charCode = '')
{
    if ($charCode == 'RAZMER_MM') {
        $string = str_replace(['x', 'х'], '×', $string);
    }
    return $string;
}
/**
 * Удаляет из корзины товары с отключенной активностью
 * @return array Результат операции
 */
function removeInactiveProductsFromBasket(): array
{
    Loader::includeModule('sale');
    Loader::includeModule('catalog');
    Loader::includeModule('iblock');

    $result = [
        'success' => false,
        'message' => '',
        'removed_count' => 0
    ];

    try {
        // Получаем текущую корзину
        $basket = Basket::loadItemsForFUser(
            Fuser::getId(),
            Context::getCurrent()->getSite()
        );

        if (!$basket) {
            $result['message'] = 'Корзина не найдена';
            return $result;
        }

        $removedCount = 0;

        // Проходим по всем товарам в корзине
        foreach ($basket as $basketItem) {
            $productId = $basketItem->getProductId();

            // Проверяем активность товара
            if (!isElementActive($productId)) {
                // Удаляем товар из корзины
                $deleteResult = $basketItem->delete();
                if ($deleteResult->isSuccess()) {
                    $removedCount++;
                }
            }
        }

        // Сохраняем изменения
        if ($removedCount > 0) {
            $saveResult = $basket->save();
            if ($saveResult->isSuccess()) {
                $result['success'] = true;
                $result['removed_count'] = $removedCount;
                $result['message'] = "Удалено товаров: {$removedCount}";
            } else {
                $result['message'] = 'Ошибка при сохранении корзины';
            }
        } else {
            $result['success'] = true;
            $result['message'] = 'Нет неактивных товаров для удаления';
        }

    } catch (Exception $e) {
        $result['message'] = 'Ошибка: ' . $e->getMessage();
    }

    return $result;
}
function getPropertiesList($sort = [], $filter = [] ) {
    $property_enums = \CIBlockPropertyEnum::GetList($sort, $filter);
    while($enum_fields = $property_enums->GetNext())
    {
        $ar[$enum_fields["ID"]] = array('ID' => $enum_fields["ID"], 'NAME' => $enum_fields["VALUE"], 'PROPERTY_ID' => $enum_fields['PROPERTY_ID']);
    }
    return $ar;
}

function getAllColors(): array
{
    $cache = \Bitrix\Main\Data\Cache::createInstance();

    if ($cache->initCache(36000, 'colors', '/colors/')) {
        $result = $cache->getVars();
    } elseif ($cache->startDataCache()) {
        $color_list_1 = getPropertiesList(['SORT' => 'ASC'], ["IBLOCK_ID"=>10, "CODE"=>'TSVET_1']) ?? [];
        $color_list_2 = getPropertiesList(['SORT' => 'ASC'], ["IBLOCK_ID"=>10, "CODE"=>'TSVET_2']) ?? [];
        $color_list_3 = getPropertiesList(['SORT' => 'ASC'], ["IBLOCK_ID"=>10, "CODE"=>'TSVET_3']) ?? [];

        $colors = array_merge($color_list_1, $color_list_2, $color_list_3);

        foreach ($colors as $color) $result[$color['ID']] = [
            'VALUE_ID' => $color['ID'],
            'NAME' => $color['NAME'],
            'PROPERTY_ID' => $color['PROPERTY_ID'],
        ];

        $cache->endDataCache($result);
    }

    return $result;
}