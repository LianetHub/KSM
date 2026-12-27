<?php
use Bitrix\Main\Loader;
Loader::includeModule("highloadblock");

use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;

// находим первую активную секцию, ее делаем главной для товара
$db_groups = CIBlockElement::GetElementGroups($arResult['ID'], true);
$groups_id = [];
while($ar_group = $db_groups->Fetch()) $groups_id[] = $ar_group["ID"];
$active_section_id = CIBlockSection::GetList(['ACTIVE' => 'Y'], ['IBLOCK_ID' => 10, '=ID' => $groups_id], false, ['ID', ])->GetNext()['ID'];
$list = CIBlockSection::GetNavChain(false, $active_section_id, array(), true);
$arResult['MAIN_SECTION'] = CIBlockSection::GetList(['ACTIVE' => 'Y'], ['IBLOCK_ID' => 10, '=ID' => $list[0]['ID']], false, ['NAME', 'ACTIVE', 'ID', 'SECTION_PAGE_URL', 'IBLOCK_SECTION_ID', 'UF_PROPERTIES_FILTER', 'UF_CHARS', ])->GetNext();

$this->__component->SetResultCacheKeys(array( "MAIN_SECTION" ) );
$this->__component->SetResultCacheKeys(array( "PROPERTIES" ) );

//Получаем ids сертификатов в HB
$arCertIds = $arResult['PROPERTIES']['CERT']["VALUE"];

$hlbl = 21;
$hlblock = HL\HighloadBlockTable::getById($hlbl)->fetch();

$entity = HL\HighloadBlockTable::compileEntity($hlblock);
$entity_data_class = $entity->getDataClass();

//Получаем данные по сертификатам из HB
try {
    $rsData = $entity_data_class::getList(array(
        'select' => array('ID', 'UF_XML_ID', 'UF_NAME', 'UF_FILE', 'UF_DEF'),
        'filter' => array('UF_XML_ID' => $arCertIds)
    ));
} catch (\Bitrix\Main\ArgumentException $e) {
    $e->getMessage();
}
$arResult['CERTIFICATES'] = [];
while ($data = $rsData->fetch()) {
    $arCerts[$data["UF_XML_ID"]] = $data;
    $data['FILE'] = CFile::GetPath($data['UF_FILE']);
    $arResult['CERTIFICATES'][] = $data;
}

$arRastvor = [];
$filter = array(
    'IBLOCK_TYPE' => 'system',
    'IBLOCK_ID' => 11,
    'ACTIVE' => 'Y'
);
$sort = array(
    'SORT' => 'ASC',
);
$select = array(
    'ID',
    'NAME',
    'PROPERTY_PICTURE',
    'PROPERTY_PICTURE_1',
    'PROPERTY_PICTURE_2',
    'PROPERTY_PICTURE_3',
);
$rsElement = \CIBlockElement::GetList($sort, $filter, false, array(), $select);
while ($arElement = $rsElement->GetNext()) {
    $arRastvor[ $arElement['ID'] ] = $arElement;
}
$arResult['RASTVOR'] = $arRastvor;
unset($arRastvor);
