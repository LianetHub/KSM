<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Корзина");
?><?$APPLICATION->IncludeComponent(
	"dm:catalog.cart",
	"",
	Array(
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"IBLOCK_ID" => 10,
		"SEF_FOLDER" => "/cart/",
		"SEF_MODE" => "Y",
		"SEF_URL_TEMPLATES" => array(
            'index'=>'index.php',
            'order'=>'order/index.php',
            'order_process'=>'order_process/index.php',
            'succ'=>'succ/index.php',
            'fail'=>'fail/index.php',
            'pdf'=>'pdf_generate/index.php',
            'complect'=>'complect/index.php',
        )
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>