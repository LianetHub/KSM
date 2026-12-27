<?php
use Bitrix\Main\Context;
$server = Context::getCurrent()->getServer();
# находим картинку для родительского раздела
$parent = CIBlockSection::GetNavChain(false, $arResult['ID'], array('ID',), true);
if(!empty($parent)) {
    $section_id = array_shift($parent)['ID'];
    $section = CIBlockSection::GetList([], ['IBLOCK_ID' => 10, '=ID' => $section_id], false, ['IBLOCK_ID', 'ID', 'PICTURE', 'UF_OG',])->GetNext();
    $picId = $section['UF_OG'] ?? $section['PICTURE'];
    $filePath = \CFile::ResizeImageGet($picId, array("width" => 800, "height" => 600), BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
    $APPLICATION->SetPageProperty('og_image', 'https://'.$server->getServerName(). $filePath);
}