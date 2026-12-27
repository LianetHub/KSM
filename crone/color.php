<?php
die();

include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("catalog");
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

use Bitrix\Sale;

$perpage = 10000;
$filter = array(
    'IBLOCK_ID' => 10,
    /*'CATALOG_CURRENCY_1' => 'EUR',*/
    /*'SECTION_ID' => 137,*/
    'INCLUDE_SUBSECTIONS' => 'Y',
    //'ID' => 20042,
    'ACTIVE' => 'Y',
);
$select = array(
    'ID',
    'NAME',
    'DETAIL_PAGE_URL',
);

$rsElement = \CIBlockElement::GetList([], $filter, false, array('nPageSize' => $perpage), $select);
$rsElement->NavStart(0);
$arResult['NAV_STRING'] = $rsElement->GetPageNavStringEx($navComponentObject, '', '');
print '<pre>';
$el = new CIBlockElement;
while ($obj = $rsElement->GetNextElement()) {
    $arItem = $obj->getFields();
    $arItem['PROPERTIES'] = $obj->getProperties();

    //print "{$arItem['NAME']}<br/>";

    #находим пестрый цвет и убираем его
    if(!empty($arItem['PROPERTIES']['COLOR']['VALUE'])) {
        if (in_array('pestriy-kirpich', $arItem['PROPERTIES']['COLOR']['VALUE'])) {
            //print "{$arItem['NAME']}<br/>";
            //print_r($arItem['PROPERTIES']['COLOR']['VALUE']);
            $array = array_filter($arItem['PROPERTIES']['COLOR']['VALUE'], function ($e) {
                return $e != 'pestriy-kirpich';
            });
            CIBlockElement::SetPropertyValueCode($arItem['ID'], "COLOR", $array);
            //print_r($array);
            if (empty($array)) {
                print "https://tech.tdkcm.ru{$arItem['DETAIL_PAGE_URL']}<br/>";
            }
            //print "<br/>------<br/>";
        }
    }
}

print $arResult['NAV_STRING'];