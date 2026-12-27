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
    /*'ID' => 5145,*/
);
$select = array(
    'ID',
    'NAME',
    'IBLOCK_ID',
    'DETAIL_TEXT',
);

$rsElement = \CIBlockElement::GetList([], $filter, false, array('nPageSize' => $perpage), $select);
$rsElement->NavStart(0);
$arResult['NAV_STRING'] = $rsElement->GetPageNavStringEx($navComponentObject, '', '');
print '<pre>';
while ($arElement = $rsElement->GetNextElement()) {
    $fields = $arElement->GetFields();
    $ELEMENT_ID = $fields['ID'];

    print "{$ELEMENT_ID} {$fields['NAME']}<br/>";

    $detail_text = $fields['~DETAIL_TEXT'];

    $detail_text = str_replace("\n", "", $detail_text);
    $detail_text = preg_replace('/<iframe\s+.*?\s+src=(".*?").*?<\/iframe><br>/i','', $detail_text);
    $detail_text = preg_replace('/<iframe\s+.*?\s+src=(".*?").*?<\/iframe>/i','', $detail_text);
    $detail_text = preg_replace('/<img[^>]+\><br>/i','', $detail_text);
    $detail_text = preg_replace('/<img[^>]+\>/i','', $detail_text);
    $detail_text = str_replace("<h3></h3>", "", $detail_text);
    $detail_text = str_replace(['<strong>', '</strong>', '<b>', '</b>', ], "", $detail_text);

    // заменяем ссылку на содержимое
    preg_match_all('/<a[^>]*?>(.*?)<\/a>/si', $detail_text, $matches);
    foreach ($matches[0] as $key => $value) {
        $str_from = $value;
        $str_to = $matches[1][$key];

        $detail_text = str_replace($str_from, $str_to, $detail_text);
    }

    #убираем лишние br
    $detail_text = preg_replace('/(<br\s*?\/?>)+$/i', '', $detail_text);
    $detail_text = preg_replace('/(<br\s*?\/?>){1,}/i', '<br>', $detail_text);

    CIBlockElement::SetPropertyValueCode($ELEMENT_ID, "CONTENT", ['TEXT' => $detail_text]);

}

print $arResult['NAV_STRING'];