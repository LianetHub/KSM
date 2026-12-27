<?php
die();
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("catalog");
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

use Bitrix\Sale;
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;

$hlbl = 21;
$hlblock = HL\HighloadBlockTable::getById($hlbl)->fetch();

$entity = HL\HighloadBlockTable::compileEntity($hlblock);
$entity_data_class = $entity->getDataClass();

$perpage = 10;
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
    'PROPERTY_VENDOR_CODE',
);

$rsElement = \CIBlockElement::GetList([], $filter, false, array('nPageSize' => $perpage), $select);
$rsElement->NavStart(0);
$arResult['NAV_STRING'] = $rsElement->GetPageNavStringEx($navComponentObject, '', '');
print '<pre>';
while ($arElement = $rsElement->GetNextElement()) {
    $fields = $arElement->GetFields();
    $ELEMENT_ID = $fields['ID'];
    $art_no = getLastFiveChars($fields['PROPERTY_VENDOR_CODE_VALUE']);

    print "{$ELEMENT_ID} | {$fields['NAME']} | {$art_no}<br/>";

    $serialize_data = file_get_contents("https://tdksm.ru/get.php?art_no={$art_no}");
    $cert_array = unserialize($serialize_data);

    print_r($cert_array);

    if(!empty($cert_array)){
        //Получаем данные по сертификатам из HB
        try {
            $rsData = $entity_data_class::getList(array(
                'select' => array('ID', 'UF_XML_ID', 'UF_NAME', 'UF_FILE', 'UF_DEF'),
                'filter' => array('UF_XML_ID' => $cert_array)
            ));
        } catch (\Bitrix\Main\ArgumentException $e) {
            $e->getMessage();
        }
        $arCertList = [];
        while ($data = $rsData->fetch()) {
            $arCertList[] = $data['UF_XML_ID'];
        }

        CIBlockElement::SetPropertyValueCode($ELEMENT_ID, "CERT", $arCertList);
    }

}
print '</pre>';
print $arResult['NAV_STRING'];