<?php
use Bitrix\Main\Context;

//$APPLICATION->SetPageProperty("header_sm", 'header_sm');
//$APPLICATION->SetPageProperty("header__logo_scaled", 'header__logo_scaled');

$server = Context::getCurrent()->getServer();
if(!empty($arResult['PROPERTIES']['GALLERY']['VALUE'])) {
    $picId = array_shift($arResult['PROPERTIES']['GALLERY']['VALUE']);
    $filePath = \CFile::ResizeImageGet($picId, array("width" => 800, "height" => 600), BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
    $APPLICATION->SetPageProperty('og_image', 'https://'.$server->getServerName().$filePath);
}


