<?php
die();
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("catalog");
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

use Bitrix\Sale;

// зануляем всю сортировку
zeroSort();

// заполняем сортировку из файла
$csv_file   = @fopen('tdkcm_export_catalog_sorting.csv', 'r');

if (!$csv_file) { $error = 'Ошибка открытия файла. Код: 003'; }

if ($csv_file) {
    while (!feof($csv_file)) {
        $data = fgetcsv($csv_file, 1000, ';');
        $art_no = $data[0]; $sort = $data[1];
        if($art_no) {
            setSort($art_no, $sort);
        }
    }
}

// получим список всех цветов в данном разделе
$color_list = getPropertiesList(['SORT' => 'ASC'], ["IBLOCK_ID"=>10, "CODE"=>'TSVET_1']);
$colors = array_map(function ($color) {
    return $color['NAME'];
}, $color_list);
//добавляем тип цвета unknown (на случай, если цвет не задан у товара)
$colors[] = 'unknown';

// идем по секциям и делаем сортировку
$arSections = getSections();
foreach ($arSections as $section) {
    print "{$section['NAME']} <br/>";
    $arTmpItems = [];
    $sort = 10000; $sort_step = 10;

    $filter = array(
        'IBLOCK_ID' => 10,
        'ACTIVE' => 'Y',
        'SECTION_ID' => $section['ID'],
        'INCLUDE_SUBSECTIONS' => 'Y',
        '=SORT' => 0,
    );
    $select = array(
        'ID',
        'NAME',
        'IBLOCK_ID',
        'PROPERTY_TSVET_1',
        'PROPERTY_VENDOR_CODE',
        'PROPERTY_PROIZVODITEL',
    );

    $rsElement = \CIBlockElement::GetList([], $filter, false, array(), $select);
    $total = 0;
    while ($arItem = $rsElement->GetNext()) {
        $color_name = $arItem['PROPERTY_TSVET_1_VALUE'] ?? 'unknown';
        $color_key = $color_name;
        $arTmpItems[$color_key][] = $arItem;
        $total ++;
    }

    $resItems = array();
    if(!empty($arTmpItems)) {
        $index = 0;

        $last_brand = '';
        while ($index < $total) {
            foreach ($colors as $color_key) {
                if(!empty($arTmpItems[$color_key])) {
                    // берем элемент из массива цвета
                    // пробуем найти сначала другого производителя, иначе - любое
                    if(!$last_brand) {
                        $arItemColored = array_shift($arTmpItems[$color_key]);
                        $last_brand = $arItemColored['PROPERTY_PROIZVODITEL_VALUE'];
                        //print "step1<br/>";d($arItemColored);d($last_brand);
                    } else {
                        // ищем другого производителя
                        $count = count($arTmpItems[$color_key]);
                        $founded = false;
                        $ar_values = $arTmpItems[$color_key];
                        for($index = 0; $index < $count; $index++) {
                            if($ar_values[$index]['PROPERTY_PROIZVODITEL_VALUE'] != $last_brand) {
                                $founded = true;
                                $arItemColored = $ar_values[$index];
                                $last_brand = $arItemColored['PROPERTY_PROIZVODITEL_VALUE'];
                                array_splice($arTmpItems[$color_key], $index, 1);
                                break;
                            }
                        }
                        if(!$founded) {
                            $arItemColored = array_shift($arTmpItems[$color_key]);
                            $last_brand = $arItemColored['PROPERTY_PROIZVODITEL_VALUE'];
                        }
                    }


                    //$arItemColored['SORT'] = $sort;
                    //setSort($arItemColored['PROPERTY_VENDOR_CODE_VALUE'], $sort);
                    $resItems[] = $arItemColored;
                }
            }
            $index++;
        }
    }


    //d($resItems);

    foreach ($resItems as $resItem) {
        d($resItem);
        echo $sort;
        setSort($resItem['PROPERTY_VENDOR_CODE_VALUE'], $sort);
        $sort+=$sort_step;
    }


}



function setSort($art_no, $sort) {
    $el = new CIBlockElement();

    $filter = array(
        'IBLOCK_TYPE' => 'catalog',
        'IBLOCK_ID' => 10,
        '=PROPERTY_VENDOR_CODE' => $art_no,
    );
    $select = array(
        'ID',
        'NAME',
        'IBLOCK_ID',
        'SORT',
    );
    $rsElement = \CIBlockElement::GetList(['SORT' => 'ASC'], $filter, false, array(), $select);
    $Element = $rsElement->GetNext();

    if($Element) {
        $ELEMENT_ID = $Element['ID'];
        $result = $el->Update($ELEMENT_ID, ['SORT' => $sort]);
    }

}
function zeroSort()
{
    $iblockId = 10;

    $connection = Bitrix\Main\Application::getConnection();
    $helper = $connection->getSqlHelper();

// Экранируем ID инфоблока
    $iblockId = (int)$iblockId;

// Формируем условие WHERE
    $where = "IBLOCK_ID = " . $iblockId;

// Формируем SQL запрос
    $sql = "UPDATE b_iblock_element 
            SET SORT = '0' 
            WHERE " . $where;

    try {
        // Выполняем запрос
        $result = $connection->queryExecute($sql);

        // Очищаем кеш инфоблоков
        CIBlock::ClearIblockTagCache($iblockId);

    } catch (Exception $e) {
        // Логируем ошибку
        AddMessage2Log("Ошибка при деактивации элементов: " . $e->getMessage(), "iblock");
    }
}
function getSections()
{
    $parentSectionId = 0; // ID родительского раздела
    $iBlockId = 10; // ID инфоблока

    $arFilter = array(
        'IBLOCK_ID' => $iBlockId,
        'SECTION_ID' => $parentSectionId, // Родительский раздел
        'ACTIVE' => 'Y', // Только активные
        'GLOBAL_ACTIVE' => 'Y', // С учетом активности родителей
    );

    $arSelect = array(
        'ID',
        'NAME',
        'CODE',
        'DESCRIPTION',
        'PICTURE',
        'UF_*', // Все пользовательские поля
    );

    $dbSections = CIBlockSection::GetList(
        array('SORT' => 'ASC'), // Сортировка
        $arFilter,
        false, // $bIncCnt - считать ли количество элементов
        $arSelect,
        array('nTopCount' => 50) // Ограничение количества
    );

    $arSubSections = array();
    while ($arSection = $dbSections->GetNext()) {
        $arSubSections[] = [
            'ID' => $arSection['ID'],
            'NAME' => $arSection['NAME'],
        ];
    }
    return $arSubSections;
}