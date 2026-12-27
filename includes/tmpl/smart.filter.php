<?php
/**
 * @var global $APPLICATION
 * @var $arResult
 * @var $arParams
 * @var $component
 * @var global $arFilter
 */

global $arPreFilter;
$arPreFilter['!PROPERTY_TOVAR_BEZ_FOTO'] = 2895;
$arPreFilter['!PROPERTY_SKRYT_NA_SAYTE'] = 2893;

$APPLICATION->IncludeComponent(
    "bitrix:catalog.smart.filter",
    "",
    array(
        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "SECTION_ID" => $arResult['CUR_SECTION']['ID'],
        "PREFILTER_NAME" => 'arPreFilter',
        "FILTER_NAME" => 'arFilter',
        "PRICE_CODE" => $arParams["~PRICE_CODE"],
        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
        "CACHE_TIME" => $arParams["CACHE_TIME"],
        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
        "SAVE_IN_SESSION" => "N",
        "FILTER_VIEW_MODE" => $arParams["FILTER_VIEW_MODE"],
        "XML_EXPORT" => "N",
        "SECTION_TITLE" => "NAME",
        "SECTION_DESCRIPTION" => "DESCRIPTION",
        'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
        "TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
        'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
        'CURRENCY_ID' => $arParams['CURRENCY_ID'],
        "SEF_MODE" => $arParams["SEF_MODE"],
        "SEF_RULE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["smart_filter"],
        "SMART_FILTER_PATH" => $arResult["VARIABLES"]["SMART_FILTER_PATH"],
        "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
        "INSTANT_RELOAD" => $arParams["INSTANT_RELOAD"],
        "CUR_SECTION" => $arResult['CUR_SECTION'],
    ),
    $component,
    array('HIDE_ICONS' => 'Y')
);

/**
 * делаем "доработку". Фильтр с Цвет 1 распространяем на Цвет 2 и Цвет 3
 */
if(array_key_exists('=PROPERTY_568', $arFilter)) {
    $allColorsInfo = getAllColors();
    $curColorId = current($arFilter['=PROPERTY_568']);
    $curColorName = $allColorsInfo[$curColorId]['NAME'] ?? '';

    if($curColorName) {
        $arTmpFilter = [];

        foreach ($allColorsInfo as $colorId => $colorData) {
            if($curColorName == $colorData['NAME']) {
                $arTmpFilter['=PROPERTY_'.$colorData['PROPERTY_ID']][] = $colorData['VALUE_ID'];
            }
        }

        if(!empty($arTmpFilter['=PROPERTY_569']) || !empty($arTmpFilter['=PROPERTY_570'])) {
            $arFilterLogic = ["LOGIC" => "OR"];
            if(!empty($arTmpFilter['=PROPERTY_568'])) $arFilterLogic = array_merge($arFilterLogic, ['=PROPERTY_568' => $arTmpFilter['=PROPERTY_568']]);
            if(!empty($arTmpFilter['=PROPERTY_569'])) $arFilterLogic = array_merge($arFilterLogic, ['=PROPERTY_569' => $arTmpFilter['=PROPERTY_569']]);
            if(!empty($arTmpFilter['=PROPERTY_570'])) $arFilterLogic = array_merge($arFilterLogic, ['=PROPERTY_570' => $arTmpFilter['=PROPERTY_570']]);

            $arFilter[] = $arFilterLogic;
            unset($arFilter['=PROPERTY_568']);
        }
    }
}