<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $APPLICATION;
if(!CModule::IncludeModule("search"))
{
	ShowError(GetMessage("SEARCH_MODULE_UNAVAILABLE"));
	return;
}
CModule::IncludeModule("iblock");

$APPLICATION->SetPageProperty("header_sm", 'header_sm');

$ajax = $_REQUEST['ajax'];
$q = $_REQUEST['q'];
//search index for keyword
$module_id = "iblock";
$obSearch = new CSearch;

$obSearch->SetOptions(array(//мы добавили еще этот параметр, чтобы не ругался на форматирование запроса
    'ERROR_ON_EMPTY_STEM' => false,
));

//$obSearch->SetLimit(200);
//$q = preg_replace('/(\S+)/', '"\\1"',$q);
$obSearch->Search(array(
    "QUERY" => $q,
    "MODULE_ID" => $module_id,
    ),
    false,
    array(
        array(
            "MODULE_ID" => "iblock",
            "PARAM2" => [10,],
        ),
    )
);

if (!$obSearch->selectedRowsCount()) {//и делаем резапрос, если не найдено с морфологией...
    $obSearch->Search(array(
        'QUERY' => $q,
        'MODULE_ID' => 'iblock',
        'PARAM2' => [10,],
    ), array(), array('STEMMING' => false));
}

//$arResult['AMOUNT'] = $obSearch->AffectedRowsCount();

$pages_count = (int)$_REQUEST['pages'] ? (int)$_REQUEST['pages'] * 24 : 24;
//$obSearch->NavStart($pages_count, false);
//$obSearch->nPageWindow = $arParams["PAGE_NAVIGATION_WINDOW"];
//$arResult["NAV_RESULT"] = $obSearch;

//$arResult["NAV_STRING"] = $obSearch->GetPageNavStringEx($navComponentObject, 'Пагинация', 'katalog');

$ids = array();
while($arSearchResult = $obSearch->GetNext()):
	//различаем товар от секции
	if($arSearchResult['PARAM1'] == 'catalog' AND $arSearchResult['PARAM2'] == 10 AND (intval($arSearchResult['ITEM_ID']))):
		$arSearchResult['TYPE'] = 'ITEM';
        $ids[] = $arSearchResult['ITEM_ID'];
	endif;
endwhile;

$arResult['AMOUNT'] = 0;

$arItems = [];
if(!empty($ids)) {
    $elements = CIBlockElement::GetList(
        [],
        [
            'IBLOCK_ID' => 10,
            'ID' => array_unique($ids),
            '!PROPERTY_TOVAR_BEZ_FOTO' => 2895,
            '!PROPERTY_SKRYT_NA_SAYTE' => 2893,
        ],
        false,
        false,
        ['ID', 'NAME', 'DETAIL_PAGE_URL',]
    );

    $elements->NavStart($pages_count, false);

    while ($element = $elements->GetNextElement()) {
        $arItems[] = $element;
    }

    $arResult['AMOUNT'] = $elements->AffectedRowsCount();
    $arResult["NAV_STRING"] = $elements->GetPageNavStringEx($navComponentObject, 'Пагинация', 'katalog');
}


$arResult['q'] = htmlspecialchars($q);
$arResult['ITEMS'] = array_merge($arItems,);
if($ajax == 'Y') {
    $arResult['AJAX'] = 'Y';
    $APPLICATION->RestartBuffer();
    $this->IncludeComponentTemplate();
    die;
}
$this->IncludeComponentTemplate();