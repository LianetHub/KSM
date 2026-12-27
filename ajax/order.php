<?php
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Sale;

$request = \Bitrix\Main\Context::getCurrent()->getRequest();

if(!$request['custom_name'] || !$request['custom_phone']) {
    print json_encode(['result' => 'error']);
    die;
}

$ORDER_ID = addOrder($request);
sendOrder($ORDER_ID);


print json_encode(['result' => 'ok']);