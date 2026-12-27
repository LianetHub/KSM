<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<?if(empty($arResult['ITEMS'])):?>
	<div class="col-8">
    	<div class="products__empty"> По вашим критериям не нашлось ни одного товара </div>
	</div>
<?php else:?>
    <?foreach ($arResult['ITEMS'] as $arItem):?>
        <div class="col-lg-2 col-xs-4">
            <?include ($_SERVER['DOCUMENT_ROOT'].'/includes/tmpl/item.php')?>
        </div>
    <?endforeach;?>
    <?=$arResult['NAV_STRING']?>
<?endif?>