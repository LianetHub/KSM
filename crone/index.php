<?php
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

$key = $_REQUEST['key'];
if($key <> 'gHGjhdjjhhjk') die('error');

use DT\Helpers\UpdateData;

(new UpdateData())->updatePrices();

// очистим кешик
\Bitrix\Main\Application::getInstance()->getManagedCache()->CleanAll();
\Bitrix\Main\Data\Cache::createInstance()->CleanDir();
