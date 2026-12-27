<?php

use Bitrix\Main\Context;

//$APPLICATION->SetPageProperty("header_sm", 'header_sm');
//$APPLICATION->SetPageProperty("header__logo_scaled", 'header__logo_scaled');

$server = Context::getCurrent()->getServer();
if (!empty($arResult['PROPERTIES']['ITEM_PICTURE_GALLERY']['VALUE'])) {
    $picId = array_shift($arResult['PROPERTIES']['ITEM_PICTURE_GALLERY']['VALUE']);
    $filePath = \CFile::ResizeImageGet($picId, array("width" => 800, "height" => 600), BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
    $APPLICATION->SetPageProperty('og_image', 'https://' . $server->getServerName() . $filePath);
}

/**
 * Итак, договорились по Похожим товарам следующим образом:
 * Если пользователь смотрит товар из любой категории кирпича, в похожих мы ему показываем того же цвета кирпич из любой кирпичной категории, плюс фасадную плитку.
 * В товарах из Фасадной плитки мы показываем того же цвета фасадную плитку, плюс глазурованные элементы.
 * В товарах из Глазурованных элементов мы показываем того же цвета глазурованные элементы, плюс фасадную плитку.
 * Черепица — только черепица того же цвета.
 * Брусчатка — только брусчатка того же цвета.
 * Керамические блоки — блоки того же формата, как просматриваемый.
 * Глаз элементы - того же цвета, но + еще глаз.кирпичи
 */
global $arFilterSome;
$arFilterSome = ['ACTIVE' => 'Y',];
$arFilterSome['!ID'] = $arResult['ID'];
$arFilterSome['!PROPERTY_TOVAR_BEZ_FOTO'] = 2895;
$arFilterSome['!PROPERTY_SKRYT_NA_SAYTE'] = 2893;

$currentColor =  $arResult['PROPERTIES']['TSVET_1']['VALUE'];

switch ($arResult['MAIN_SECTION']['ID']) {
    //кирпичи
    case 150:
    case 155:
    case 206:
    case 207:
    case 208:
        $arFilterSome['=IBLOCK_SECTION_ID'] = [150, 155, 206, 207, 208];
        $arFilterSome['=PROPERTY_TSVET_1_VALUE'] = $currentColor;
        break;
    case 191:
        //черепица
        $arFilterSome['=IBLOCK_SECTION_ID'] = [191];
        $arFilterSome['=PROPERTY_TSVET_1_VALUE'] = $currentColor;
        break;
    case 137:
        //керамические блоки
        $arFilterSome['=IBLOCK_SECTION_ID'] = [137];
        $arFilterSome['=PROPERTY_FORMAT_VALUE'] = $arResult['PROPERTIES']['FORMAT']['VALUE'];
        break;
    case 210:
        //Глазурованные элементы
        $arFilterSome['SECTION_ID'] = [206, 207];
        $arFilterSome['PROPERTY_TSVET_1_VALUE'] = $currentColor;
        break;
}
?>
<? $APPLICATION->IncludeComponent(
    "bitrix:catalog.section",
    "same",
    array(
        "IBLOCK_TYPE" => 'catalog',
        "IBLOCK_ID" => 10,
        "FILTER_NAME" => 'arFilterSome',
        "PAGE_ELEMENT_COUNT" => 4,
        'DISPLAY_BOTTOM_PAGER' => 'N',
        'INCLUDE_SUBSECTIONS' => 'Y',
        'ELEMENT_SORT_FIELD' => 'ACTIVE_FROM',
        'ELEMENT_SORT_ORDER' => 'RAND',
        'ELEMENT_SORT_FIELD2' => 'RAND',
        'ELEMENT_SORT_ORDER2' => '',
    )
); ?>
</main>
