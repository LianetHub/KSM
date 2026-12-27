<?php

namespace DT\Helpers;

use Bitrix\Sale;

class UpdateData
{
    private $currency_kf;
    private $perpage = 100000;
    function __construct()
    {
        $this->currency_kf = 0;
        $data = file_get_contents('https://www.cbr-xml-daily.ru/daily_json.js');
        $data = json_decode($data);
        $usd = $data->Valute->USD->Value;
        $eur = $data->Valute->EUR->Value;
        $this->currency_kf = round($eur, 2);
    }
    public function updatePrices()
    {
        $filter = array(
            'IBLOCK_ID' => 10,
            /*'CATALOG_CURRENCY_1' => 'EUR',*/
            /*'SECTION_ID' => 184,*/
            'INCLUDE_SUBSECTIONS' => 'Y',
            /*'ID' => 7129,*/
            /*'ACTIVE' => 'Y',*/
        );
        $select = array(
            'ID',
            'NAME',
            'DETAIL_PAGE_URL',
            'SECTION_ID',
            'CATALOG_PRICE_1',
            'PROPERTY_SHTUK_V_M',
            'PROPERTY_SHTUK_V_M_1',
            'PROPERTY_VID',
        );

        $rsElement = \CIBlockElement::GetList([], $filter, false, array('nPageSize' => $this->perpage), $select);
        $rsElement->NavStart(0);
        $arResult['NAV_STRING'] = $rsElement->GetPageNavStringEx($navComponentObject, '', '');
        $el = new \CIBlockElement;
        while ($arElement = $rsElement->GetNext()) {
            $ELEMENT_ID = $arElement['ID'];

            $price = (float)round($arElement['CATALOG_PRICE_1'], 2);
            $currency = $arElement['CATALOG_CURRENCY_1'];
            if ($currency == 'EUR') $price = round($price * $this->currency_kf + 0.5);

            $price_square = 0; $price_qube = 0;

            $groups_id_list = [];
            $db_groups = \CIBlockElement::GetElementGroups($ELEMENT_ID, true);
            while ($grp =$db_groups->Fetch()) {
                $groups_id_list[] = $grp['ID'];
            }
            $groups_id = $groups_id_list[0];

            print $arElement['ID'] . ' ' . $arElement['NAME'] . '<br/>';
            // print '<pre>';
            // print_r($arElement);
            // print '</pre>';
            //print_r($groups_id_list);
            //print "groups_id = $groups_id<br/><br/>";


            // применим формулу для расчета м2
            $list = \CIBlockSection::GetNavChain(false, $groups_id, array(), true);
            //print_r($arElement);
            $base_section_id = $list[0]['ID'];
            //print "base_section_id = $base_section_id<br/>";
            $formula_id = false; $formula_cube_id = false;
            switch ($base_section_id) {
                case 150: // кирпич ручной формовки
                case 155: // клинкерный кирпич
                case 206: // ригельный кирпич
                case 207: // глазурованный кирпич
                case 208: // керамический кирпич
                    /*
                     * старое
                     * $formula_id = 7490;*/
                    $formula_id = false;
                    $amount_in_m2 = (int)preg_replace("/[^,.0-9]/", '', $arElement["PROPERTY_SHTUK_V_M_VALUE"]);
                    $price_square = round($price * $amount_in_m2, 2);
                    $price_cube = 0;
                    break;
                case 137:
                    # керамический блок
                    /**
                     * старое
                    $price_square = 0;
                    $formula_id = false;
                    $formula_cube_id = 7492;

                    # внимание! некоторые керамические блоки считаем по формуле м2
                    if($arElement['PROPERTY_USE_VALUE'] == 'internal_partitions') {
                    $formula_id = 7490;
                    $formula_cube_id = false;
                    $price_cube = 0;
                    }
                     */
                    $amount_in_m3 = (int)preg_replace("/[^,.0-9]/", '', $arElement["PROPERTY_SHTUK_V_M_1_VALUE"]);
                    $price_cube = round($price * $amount_in_m3, 2);
                    break;
                case 184: // брусчатка
                    /*
                    if(in_array(185, $groups_id_list)) { // клинкерная
                        $formula_id = 7499;
                    }
                    if(in_array(186, $groups_id_list)) { // тротуарная
                        // Для тротуарной плитки цены за м2 уже в самой цене
                        $formula_id = false;
                        $price_square = round($price, 2);
                        $price = 0; // за штуку убираем
                    }
                    */
                    $formula_id = false;

                    $vid = $arElement["PROPERTY_VID_VALUE"];
                    if($vid == 'Клинкерная') {
                        $amount_in_m2 = (int)preg_replace("/[^,.0-9]/", '', $arElement["PROPERTY_SHTUK_V_M_VALUE"]);
                        $price_square = round($price * $amount_in_m2, 2);
                        $price_cube = 0;
                    }
                    if($vid == 'Минеральная') {
                        // Для тротуарной плитки цены за м2 уже в самой цене
                        $price_square = $price;
                        $price = 0;
                        $price_cube = 0;
                    }
                    break;
                case 210:
                    # Глазурованные элементы
                    $formula_id = false;
                    $amount_in_m2 = (int)preg_replace("/[^,.0-9]/", '', $arElement["PROPERTY_SHTUK_V_M_VALUE"]);
                    $price_square = round($price * $amount_in_m2, 2);
                    break;
            }
            if ($formula_id) {
                $formulaStr = \CIBlockElement::GetList([], ['=ID' => $formula_id], false, array(), ['PROPERTY_FORMULA'])->GetNext()['PROPERTY_FORMULA_VALUE'];
                $squire = $arElement['PROPERTY_SQUARE_PICES_VALUE'];
                $width = $arElement["PROPERTY_WIDTH_VALUE"] / 1000;
                $thikness = $arElement["PROPERTY_THIKNESS_VALUE"] / 1000;
                $height = $arElement["PROPERTY_TOLSCHINA_VALUE"] / 1000;

                //print "$squire $width $thikness $height<br/>";

                if(!$width || !$thikness || !$height) {
                    $result = 0;
                } else {
                    $formula = '$result=' . $formulaStr . ";";
                    eval($formula);
                }
                $price_square = round($result * $price, 2);
            }
            if ($formula_cube_id) {
                $formulaStr = \CIBlockElement::GetList([], ['=ID' => $formula_cube_id], false, array(), ['PROPERTY_FORMULA'])->GetNext()['PROPERTY_FORMULA_VALUE'];
                $squire = $arElement['PROPERTY_SQUARE_PICES_VALUE'];
                $width = $arElement["PROPERTY_WIDTH_VALUE"] / 1000;
                $thikness = $arElement["PROPERTY_THIKNESS_VALUE"] / 1000;
                $height = $arElement["PROPERTY_TOLSCHINA_VALUE"] / 1000;

                if(!$width || !$thikness || !$height) {
                    $result = 0;
                } else {
                    $formula = '$result=' . $formulaStr . ";";
                    eval($formula);
                }
                $price_cube = round($result * $price, 2);
            }

            print "price = $price; price_square = $price_square; price_cube = $price_cube<br/><br/>";

            //если нет картинки, то выключаем товар
            /*
            if(!$arElement['PROPERTY_ITEM_PICTURE_VALUE']) {
                //удаляем
                print "удаляем: {$ELEMENT_ID}<br/>";
                $el->Update($ELEMENT_ID, ['ACTIVE' => 'N']);
            }
            */

            \CIBlockElement::SetPropertyValueCode($ELEMENT_ID, "PRICE_UNIT", $price);
            \CIBlockElement::SetPropertyValueCode($ELEMENT_ID, "PRICE_SQUARE", $price_square);
            \CIBlockElement::SetPropertyValueCode($ELEMENT_ID, "PRICE_CUBE", $price_cube);
        }
    }
}