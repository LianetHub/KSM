<?php
use Bitrix\Main\Loader;

if($arResult['PROPERTIES']['DESCRIPTION']['VALUE']) $arResult['PROPERTIES']['DESCRIPTION']['VALUE'] = str_replace("\n", "<br/>", $arResult['PROPERTIES']['DESCRIPTION']['VALUE']);

$this->__component->SetResultCacheKeys(['PROPERTIES']);