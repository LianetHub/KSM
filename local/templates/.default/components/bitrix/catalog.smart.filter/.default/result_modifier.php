<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

// преобразуем коды фильтров в их ID
$arResult['FILTERS'] = [];
$arResult['SHOW_PRICE_FILTER'] = false; //выводим ли фильтр с ценой
foreach ($arParams['CUR_SECTION']['UF_PROPERTIES_FILTER'] as $filter_code) {
    if($filter_code == 'PRICE') {
        $arResult['SHOW_PRICE_FILTER'] = 'PRICE_UNIT'; // цена за 1 шт
        continue;
    }
    if($filter_code == 'PRICE_M2') {
        $arResult['SHOW_PRICE_FILTER'] = 'PRICE_SQUARE'; // цена за 1 кв.м
        continue;
    }
    if($filter_code == 'PRICE_M3') {
        $arResult['SHOW_PRICE_FILTER'] = 'PRICE_CUBE'; // цена за 1 м3
        continue;
    }
    $filter_id = CIBlockProperty::GetList(Array(), Array("CODE" => $filter_code,))->GetNext()['ID'];
    $arResult['FILTERS'][] = $filter_id;
}