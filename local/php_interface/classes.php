<?php
use Bitrix\Main\Loader;

$pathClasses = "/local/php_interface/classes/";
Loader::registerAutoLoadClasses(null, [
    'US\Helpers\Webp'       => $pathClasses.'Webp.php',
    'US\Helpers\Image'      => $pathClasses.'Image.php',
]);