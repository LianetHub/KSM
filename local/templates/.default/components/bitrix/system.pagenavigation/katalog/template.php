<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if($arResult['NavPageCount'] == 1) return true;
if($arResult["NavPageNomer"] >= $arResult['NavPageCount']) return true;

$strNavQueryString = $arResult['NavQueryString'];
// убираем параметр ajax
$strNavQueryString = str_replace(['ajax=Y&amp;', 'ajax=Y&'], '', $strNavQueryString);
$arr_uri = explode('/', $arResult["sUrlPath"]);
?>
<div class="col-8" id="more__button">
    <a data-type="<?=$arr_uri[1]?>" href="<?=$arResult["sUrlPathParams"]?>PAGEN_<?=$arResult["NavNum"]?>=<?=$arResult['NavPageNomer']+1?>" class="products__more">Показать ещё ↓</a>
</div>