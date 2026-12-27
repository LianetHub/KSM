<?php

use US\Helpers\Image;
use US\Helpers\Webp;

set_time_limit(0);
/** @var CBitrixComponent $this */
/** @var array $arParams */
/** @var array $arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */

/** @global CMain $APPLICATION */


if (! defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$filePath = $arParams['PATH'];

if ($arParams['ID'] > 0) {
    $filePath = CFile::GetPath($arParams['ID']);
}

if ($arParams['IS_PREVIEW']) {
    $filePath = \CFile::ResizeImageGet($arParams['ID'], array("width" => $arParams['PREVIEW_WIDTH'], "height" => $arParams['PREVIEW_HEIGHT']), $arParams['RESIZE_TYPE'] ? $arParams['RESIZE_TYPE'] : BX_RESIZE_IMAGE_PROPORTIONAL, 90)['src'];
}

$fileWebpPath = Webp::get($filePath);

$arResult['ORIGINAL_SRC']  = $filePath;
$arResult['SRC']           = $fileWebpPath;
$arResult['ALT']           = $arParams['ALT'];
$arResult['PICTURE_CLASS']           = $arParams['PICTURE_CLASS'];
$arResult['IMG_CLASS']           = $arParams['IMG_CLASS'];

$template = '';
if(!empty($arParams['SET'])) $template = 'set';
if($arParams['EMPTY'] == 'Y') return true;
$this->IncludeComponentTemplate($template);