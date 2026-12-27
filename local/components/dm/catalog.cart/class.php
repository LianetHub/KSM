<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Localization\Loc as Loc;
use Bitrix\Sale;
use Bitrix\Sale\Delivery\Services\Manager;
use Bitrix\Main\Application;
use Bitrix\Main\Context;
use Bitrix\Highloadblock\HighloadBlockTable;
// подключаем модуль highloadblock
\Bitrix\Main\Loader::includeModule("highloadblock");
use Bitrix\Highloadblock as HL;

CBitrixComponent::includeComponentClass('nota:standard.elements');

CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

$docRoot = Application::getDocumentRoot();

include $docRoot . '/tfpdf/fpdf.php';
include $docRoot . '/tfpdf/exfpdf.php';
include $docRoot . '/tfpdf/easyTable.php';

class PDF extends exFPDF
{
    public $docRoot;
    public $serverName;
    protected $mmToPx = 0.2645833333;
    protected $offsetInPx = [54, 42];
    public $dimensions, $offset, $x, $y;

    public function calc($px)
    {
        return $px * $this->mmToPx;
    }

    public function Init()
    {
        $this->docRoot = Application::getDocumentRoot();
        $this->serverName = Context::getCurrent()->getServer()->getServerName();
        $this->AddFont('KSM-Bold', 'B', 'KSM-Bold.php');
        $this->AddFont('KSM-Regular', '', 'KSM-Regular.php');
        $this->SetFont('KSM-Regular', '', 8);

        $this->dimensions = [
            'x' => 210,
            'y' => 297,
        ];
        $this->offset = [
            'x' => $this->calc($this->offsetInPx[0]),
            'y' => $this->calc($this->offsetInPx[1]),
        ];
        $this->_x = $this->offset['x'];
        $this->_y = $this->offset['y'];
    }

    public function fromr($px)
    {
        return $this->dimensions['x'] - $this->offset['x'] - $this->calc($px);
    }


    // Page header
    function Header()
    {
        if($this->PageNo() > 0) {
            $this->SetXY($this->_x, $this->_y);
            $this->Image($this->docRoot . '/img/ksm-materials.png', $this->_x, $this->_y, 35);

            $this->SetXY($this->fromr(200) - $this->calc(35), $this->_y - $this->calc(12));
            $this->SetFontSize(8);
            $this->Cell($this->calc(200), 10, i('Выбранные материалы'), 0, 0, 'R');
            $this->SetXY($this->fromr(200) - $this->calc(35), $this->_y + $this->calc(2));
            $this->Cell($this->calc(200), 10, date('d.m.Y'), 0, 0, 'R');

            // печатаем номер странички жирным
            $this->SetFont('KSM-Bold', 'B', 12);
            $this->SetXY($this->fromr(50), $this->_y - $this->calc(5));
            $this->Cell($this->calc(50), 10, str_pad($this->PageNo(), 2, '0', STR_PAD_LEFT), 0, 0, 'R');

            $this->SetXY($this->_x, 30);
        }
    }

    // Page footer
    function Footer()
    {
        $inputGap = $this->calc(20);
        $inputWidth = ($this->dimensions['x'] - ($this->offset['x']*2) - ($inputGap*2)) / 3;
        $col1 = $this->_x + $inputWidth + $inputGap;
        $col2 = $this->_x + (($inputWidth + $inputGap)*2);

        $this->SetFontSize(8);
        $this->SetTextColor(79, 79, 79);
        $this->Image($this->docRoot . '/img/logo-short.png', $this->_x, $this->calc(1063), 33);

        $this->SetXY($col1, $this->calc(-65));
        $this->Cell(0,10,i(\Bitrix\Main\Config\Option::get( "askaron.settings", "UF_PHONE")),0,0,'L',false,'tel:'.\Bitrix\Main\Config\Option::get( "askaron.settings", "UF_PHONE"));
        $this->SetXY($col1, $this->calc(-50));
        $this->Cell(0,10,i(\Bitrix\Main\Config\Option::get( "askaron.settings", "UF_EMAIL")),0,0,'L',false,'mailto:'.\Bitrix\Main\Config\Option::get( "askaron.settings", "UF_EMAIL"));

        $address = str_replace(["\n", "\r", "&nbsp;"], ' ',  \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_ADDRESS2"));
        $address = str_replace("  ", ' ',  $address);
        $this->SetXY($col2, $this->calc(-53));
        $this->MultiCell(60, 4, i($address), 0, 'L');
    }
}

class CatalogCart extends StandardElementsComponent
{
    /**
     * подключает языковые файлы
     */
    public function onIncludeComponentLang()
    {
        $this->includeComponentLang(basename(__FILE__));
        Loc::loadMessages(__FILE__);
    }

    /**
     * подготавливает входные параметры
     *
     * @param $params
     *
     * @return array
     */
    public function onPrepareComponentParams($params)
    {
        $result = parent::onPrepareComponentParams($params);

        return $result;
    }

    /**
     * выполяет действия перед кешированием
     */
    protected function executeProlog()
    {
        global $APPLICATION;
        parent::executeProlog();

    }

    /**
     * получение результатов
     */
    protected function getResult()
    {
        global $APPLICATION;
        parent::getResult();

        // прежде убираем из корзины неактивные элементы
        removeInactiveProductsFromBasket();

        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
        $basketItems = $basket->getBasketItems();
        $amount = count($basketItems);

        if ($this->page == 'index') $this->page = '';

        if ($this->page == 'complect') {
            $id = $_REQUEST["id"];
            if(!$id) LocalRedirect('/cart/?error=true');

            $complect = $this->getComplect($id);
            if(!$complect) LocalRedirect('/cart/?error=true');

            $json = $complect['PROPERTY_DATA_VALUE'];
            $items = json_decode($json, true);

            //сначала очищаем корзину
            if(is_array($items) && !empty($items)) {
                foreach ($basketItems as $arItem) \CSaleBasket::Delete($arItem->getId());
                $arts = array_map(function($item) {return $item['ART'];}, $items);
                //добавляем в корзину товары из комлекта
                $db_list = CIBlockElement::GetList([], ['=PROPERTY_VENDOR_CODE' => $arts, 'ACTIVE' =>'Y',], false, false, ['ID', 'DETAIL_PAGE_URL', 'NAME', 'IBLOCK_ID',]);
                while($arItem = $db_list->GetNext()){
                    $fields = [
                        'PRODUCT_ID' => $arItem['ID'], // ID товара, обязательно
                        'QUANTITY' => 1, // количество, обязательно
                        'PROPS' => [
                        ],
                    ];
                    $r = Bitrix\Catalog\Product\Basket::addProduct($fields);
                }
            }
            LocalRedirect('/cart/');
        }

        if ($this->page == 'pdf') {
            if (!$amount) {
                LocalRedirect('/cart/');
                die;
            }
            $APPLICATION->RestartBuffer();
            $this->generatePDF($basketItems);
            die;
        }

        //if (!$amount)  $this->page = 'empty';

        if (!$this->page) {
            $arCartItems = [];
            foreach ($basketItems as $arItem){
                $productID = $arItem->getProductId();
                /*
                if(isElementActive($productID, 10)){
                    $arCartItems[] = $productID;
                }
                */
                $arCartItems[] = $productID;
            }
            $this->arResult['CART_ITEMS'] = $arCartItems;
        }
    }

    /**
     * выполняет действия после выполения компонента, например установка заголовков из кеша
     */
    protected function executeEpilog()
    {
        global $APPLICATION;
        //$APPLICATION->SetPageProperty("header_sm", 'header_sm');
    }

    /**
     * выполняет логику работы компонента
     */
    public function executeComponent()
    {
        try {
            $this->setSefDefaultParams();
            $this->getResult();
            $this->executeEpilog();
            $this->includeComponentTemplate($this->page);

        } catch (Exception $e) {
            ShowError($e->getMessage());
        }
    }

    protected function generatePDF($basketItems) {
        $pdf = new PDF('P', 'mm', 'A4');
        $pdf->Init();
        $pdf->SetLeftMargin($pdf->offset['x']);
        $pdf->SetRightMargin($pdf->offset['x']);
        $pdf->AddPage();

        $pdf->AddFont('KSM-Bold', 'B', 'CygreBold.php');
        $pdf->AddFont('KSM-Medium', '', 'KSM-Medium.php');
        $pdf->AddFont('KSM-Regular', '', 'KSM-Regular.php');
        $pdf->SetFont('KSM-Regular', '', 24);

        // breakpoints and measurements
        $inputGap = $pdf->calc(20);
        $inputWidth = ($pdf->dimensions['x'] - ($pdf->offset['x']*2) - ($inputGap*2)) / 3;
        $col1 = $pdf->_x + $inputWidth + $inputGap;
        $col2 = $pdf->_x + (($inputWidth + $inputGap)*2);

        $Y = $pdf->calc(100);
        $pdf->setXY($pdf->_x, $Y);

        $index = 1; $amount = count($basketItems);
        foreach ($basketItems as $basketItem) {
            $product_id = $basketItem->getProductId();
            $db_list = CIBlockElement::GetList([], ['=ID' => $product_id], false, false, ['ID', 'DETAIL_PAGE_URL', 'NAME', 'IBLOCK_ID',])->GetNextElement();
            $arItem = $db_list->getFields();
            $arItem['PROPERTIES'] = $db_list->getProperties();

            // находим первую активную секцию, ее делаем главной для товара
            $db_groups = CIBlockElement::GetElementGroups($arItem['ID'], true);
            $groups_id = [];
            while($ar_group = $db_groups->Fetch()) $groups_id[] = $ar_group["ID"];
            $active_section_id = CIBlockSection::GetList(['ACTIVE' => 'Y'], ['IBLOCK_ID' => 10, '=ID' => $groups_id], false, ['ID', ])->GetNext()['ID'];
            $list = CIBlockSection::GetNavChain(false, $active_section_id, array(), true);
            $main_section = CIBlockSection::GetList(['ACTIVE' => 'Y'], ['IBLOCK_ID' => 10, '=ID' => $list[0]['ID']], false, ['NAME', 'ACTIVE', 'ID', 'SECTION_PAGE_URL', 'IBLOCK_SECTION_ID', 'UF_PROPERTIES_FILTER', 'UF_CHARS', ])->GetNext();

            $Y=$pdf->GetY() + $pdf->calc(8);
            $pdf->setXY($pdf->_x, $Y);
            $pdf->SetFont('KSM-Bold', 'B', 16);
            /*
            $pdf->Write(7, i($arItem['NAME']));
            $pdf->Ln(11);
            */
            $url = 'https://'.$pdf->serverName.$arItem['DETAIL_PAGE_URL'];
            $table = new easyTable($pdf, '{155}', 'border:0; align:L; margin: 0; paddingX: 0;');
            $table->easyCell('<s "href:'.$url.'">'.i($arItem['NAME']).'</s>', 'align: L; valign:T;');
            $table->printRow();
            $table->endTable(1);

            $picture_arrow = $pdf->docRoot . '/img/frame.png';
            $Y=$pdf->GetY() + $pdf->calc(2);
            $pdf->setXY($pdf->_x, $Y);
            $pdf->SetFont('KSM-Regular', '', 10);
            $table = new easyTable($pdf, '{38, 5}', 'border:0; align:L; margin: 0; paddingX: 0.1;');
            $table->easyCell('<s "href:'.$url.'">'.i('Открыть на сайте').'</s>', 'valign:M; align:L;');
            $table->easyCell('', 'valign:T; align: L; img:' . $picture_arrow . ', w4; paddingY: 0.5;');
            $table->printRow();
            $table->endTable(8);

            // пробуем вывести картинку
            $picture_main = \CFile::ResizeImageGet($arItem['PROPERTIES']['ITEM_PICTURE']['VALUE'], array("width" => 1000, "height" => 1000), BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
            if($picture_main) {
                $ext = pathinfo($picture_main, PATHINFO_EXTENSION);
                if($ext == 'png' || $ext == 'jpg') {
                    $table = new easyTable($pdf, '%{55, 45}', '');
                    $table->easyCell('', 'valign:M; align:L; img:' . $pdf->docRoot . $picture_main . ', w140;');
                    $table->printRow();
                    $table->endTable(4);
                }
            }

            $price_unit = number_format((float)$arItem['PROPERTIES']['PRICE_UNIT']['VALUE'], 2, ',', ' ').' р/шт.';
            $price_square = '';
            if(isset($arItem['PROPERTIES']['PRICE_SQUARE']['VALUE']) && (float)$arItem['PROPERTIES']['PRICE_SQUARE']['VALUE'] > 0) {
                $price_square = number_format((float)$arItem['PROPERTIES']['PRICE_SQUARE']['VALUE'], 2, ',', ' ').' р/м';
            }
            $price_cube = '';
            if(isset($arItem['PROPERTIES']['PRICE_CUBE']['VALUE']) && (float)$arItem['PROPERTIES']['PRICE_CUBE']['VALUE'] > 0) {
                $price_cube = number_format((float)$arItem['PROPERTIES']['PRICE_CUBE']['VALUE'], 2, ',', ' ').' р/м';
            }
            # в итоге выводим или цену за м2 или за м3
            $price_display = ''; $measure = '';
            if($price_square) { $price_display = $price_square; $measure = '2';};
            if($price_cube) { $price_display = $price_cube; $measure = '3';};

            $pdf->SetFont('KSM-Regular', '', 16);
            if((float)$arItem['PROPERTIES']['PRICE_UNIT']['VALUE'] > 0) {
                $table = new easyTable($pdf, '{50, 45, 5}', 'border:0; align:L; margin: 0; paddingX: 0.1;');
                $table->easyCell(i($price_unit), 'valign:M; align:L;');
                $table->easyCell(i($price_display), 'valign:T; align:R;');
                if($price_display) {
                    $table->easyCell('<s "font-size:9;line-height:2.5;">'.$measure.'</s>', 'valign:T; align:L;');
                } else {
                    $table->easyCell('', 'valign:T; align:L;');
                }
            } else {
                $table = new easyTable($pdf, '{45, 5}', 'border:0; align:L; margin: 0; paddingX: 0.1;');
                $table->easyCell(i($price_display), 'valign:T; align:R;');
                $table->easyCell('<s "font-size:9;line-height:2.5;">'.$measure.'</s>', 'valign:T; align:L;');
            }
            $table->printRow();
            $table->endTable(4);

            $Y=$pdf->GetY() + $pdf->calc(8);
            $pdf->setXY($pdf->_x, $Y);
            $pdf->SetFont('KSM-Bold', 'B', 14);
            $pdf->Write(7, i('Характеристики'));
            $pdf->Ln(8);

            $pdf->SetFont('KSM-Regular', '', 14);
            $table=new easyTable($pdf, '%{51, 1, 48}', 'border:B;font-size:9;');

            $arChars = modifyChars([
                'UF_CHARS' =>  $main_section['UF_CHARS'],
                'DISPLAY_PROPERTIES' => $arItem['PROPERTIES'],
                'VID' => $arItem['PROPERTIES']['VID']['VALUE_XML_ID'],
            ]);

            foreach ($arChars as $code) {
                $char = $arItem['PROPERTIES'][$code];
                $char_value = '';

                if($char['USER_TYPE'] != 'directory') {
                    if(is_array($char['VALUE'])) {
                        $char_value = implode(', ', $char['VALUE']);
                    } else {
                        $char_value = $char['VALUE'];
                    }
                } else {
                    if(isset($char['USER_TYPE_SETTINGS']['TABLE_NAME'])) {
                        $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
                            array(
                                "filter" => array(
                                    '=TABLE_NAME' => $char['USER_TYPE_SETTINGS']['TABLE_NAME']
                                )
                            )
                        )->fetch();
                        $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
                        $entity_data_class = $entity->getDataClass();
                        $res = $entity_data_class::getList(array(
                            'select' => array('ID', 'UF_NAME', 'UF_XML_ID',),
                            'filter' => array('UF_XML_ID' => $char['VALUE'])
                        ));
                        $arr_values = [];
                        while ($hl_el = $res->Fetch()) {
                            $arr_values[] = $hl_el['UF_NAME'];
                        }
                        $char_value = implode(', ', $arr_values);
                    }
                }
                if(!$char['NAME'] || empty($char_value)) continue;

                if($code == 'VENDOR_CODE') {
                    $char_value = getLastFiveChars($char_value);
                }

                $arPropNameMeasure = splitNameAndUnit($char["NAME"]);
                $table->easyCell(i(manageTitle($arPropNameMeasure['name'])), 'valign:T; font-family:KSM-Medium;paddingY:1.5;');
                $table->easyCell('', 'valign:T;border: 0;');
                $table->easyCell(i($char_value.$arPropNameMeasure['unit']), 'valign:T;paddingY:1.5;');
                $table->printRow();

            }
            $table->endTable(10);

            if($index < $amount) $pdf->AddPage();
            $Y = $pdf->calc(100);
            $pdf->setXY($pdf->_x, $Y);

            $index++;
        }

        //$pdf->Output('I', 'tdkcm.pdf', true);
        $filename = '/cart/pdf/tdkcm-'.time().'.pdf';
        $pdf->Output('F', Application::getDocumentRoot().'/'.$filename);
        LocalRedirect($filename);
    }

    protected function getComplect($id) {
        $rsElement = \CIBlockElement::GetList([], ['NAME' => $id, 'ACTIVE' => 'Y',], false, array(), ['ID', 'PROPERTY_DATA', 'PROPERTY_VALUES']);
        $arElement = $rsElement->Fetch();
        return $arElement;
    }
}