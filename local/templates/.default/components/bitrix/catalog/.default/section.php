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
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;

$this->setFrameMode(true);

if(isset($arResult['VARIABLES']['SECTION_CODE'])) {
	$arResult['CUR_SECTION'] = CIBlockSection::GetList([], ['DEPTH_LEVEL' => 1, 'IBLOCK_ID' => 10, '=CODE' => $arResult['VARIABLES']['SECTION_CODE']], false, ['NAME', 'ID', 'CODE', 'IBLOCK_SECTION_ID', 'UF_PROPERTIES_FILTER', 'UF_CHARS', ])->GetNext();
}
?>
<?
include($_SERVER["DOCUMENT_ROOT"]."/".$this->GetFolder()."/section_horizontal.php");