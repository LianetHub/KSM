<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$APPLICATION->RestartBuffer();
unset($arResult["COMBO"]);
$APPLICATION->RestartBuffer();
echo trim(CUtil::PHPToJSObject($arResult, true));
?>
