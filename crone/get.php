<?php
die();

include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

$art_no = $_GET['art_no'];
if (!$art_no) die('ошибка');

$filter = array(
    'IBLOCK_TYPE' => 'catalog',
    'IBLOCK_ID' => 2,
    'ACTIVE' => 'Y',
    'PROPERTY_VENDOR_CODE' => $art_no,
);
$sort = array(
    'SORT' => 'ASC',
);
$select = array(
    'ID',
    'NAME',
    'IBLOCK_ID',
);
$rsElement = \CIBlockElement::GetList($sort, $filter, false, array(), $select);
$Element = $rsElement->GetNextElement();
$arFields = $Element->GetFields();
$arProperties = $Element->GetProperties(false, ['CODE' => 'CERT']);

print serialize($arProperties['CERT']['VALUE']);