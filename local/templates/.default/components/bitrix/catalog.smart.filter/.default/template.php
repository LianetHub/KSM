<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);


//print'<pre>';
//print_r($arResult);
//print '</pre>';
?>
<? if (!empty($arResult['FILTERS'])) { ?>
    <form name="<?php echo $arResult["FILTER_NAME"] . "_form" ?>" action="<?php echo $arResult["FORM_ACTION"] ?>"
          method="get" class="filter products__filters" onsubmit="return false">
        <?php foreach ($arResult["HIDDEN"] as $arItem): ?>
            <input type="hidden" name="<?php echo $arItem["CONTROL_NAME"] ?>"
                   id="<?php echo $arItem["CONTROL_ID"] ?>"
                   value="<?php echo $arItem["HTML_VALUE"] ?>"/>
        <?php endforeach; ?>
        <div class="row">
            <? /*** фильтр с ценой за шт или кв.м. **/
            if ($arResult['SHOW_PRICE_FILTER']) {
                $key = false;
                if ($arResult['SHOW_PRICE_FILTER'] == 'PRICE_UNIT') $key = 441;
                if ($arResult['SHOW_PRICE_FILTER'] == 'PRICE_SQUARE') $key = 442;
                if ($arResult['SHOW_PRICE_FILTER'] == 'PRICE_CUBE') $key = 468;
                if ($key && !empty($arResult['ITEMS'][$key])) {
                    $arItem = $arResult['ITEMS'][$key];
                    if ($arResult['SHOW_PRICE_FILTER'] == 'PRICE_UNIT') {
                        $placeholder['MIN'] = floor($arItem["VALUES"]["MIN"]["VALUE"]); $placeholder['MIN'] = number_format((float)$placeholder['MIN'], 0, ',', ' ') .' ₽/шт';
                        $placeholder['MAX'] = floor($arItem["VALUES"]["MAX"]["VALUE"]); $placeholder['MAX'] = number_format((float)$placeholder['MAX'], 0, ',', ' ') .' ₽/шт';
                        $meausure = '₽/шт';
                    }
                    if ($arResult['SHOW_PRICE_FILTER'] == 'PRICE_SQUARE') {
                        $placeholder['MIN'] = floor($arItem["VALUES"]["MIN"]["VALUE"]); $placeholder['MIN'] = number_format((float)$placeholder['MIN'], 0, ',', ' ') .' ₽/м²';
                        $placeholder['MAX'] = floor($arItem["VALUES"]["MAX"]["VALUE"]); $placeholder['MAX'] = number_format((float)$placeholder['MAX'], 0, ',', ' ') .' ₽/м²';
                        $meausure = '₽/м²';
                    }
                    if ($arResult['SHOW_PRICE_FILTER'] == 'PRICE_CUBE') {
                        $placeholder['MIN'] = floor($arItem["VALUES"]["MIN"]["VALUE"]); $placeholder['MIN'] = number_format((float)$placeholder['MIN'], 0, ',', ' ') .' ₽/м³';
                        $placeholder['MAX'] = floor($arItem["VALUES"]["MAX"]["VALUE"]); $placeholder['MAX'] = number_format((float)$placeholder['MAX'], 0, ',', ' ') .' ₽/м³';
                        $meausure = '₽/м³';
                    }

                    //if($arItem["VALUES"]["MIN"]["HTML_VALUE"]) $arItem["VALUES"]["MIN"]["HTML_VALUE"] = number_format((float)$arItem["VALUES"]["MIN"]["HTML_VALUE"], 2, ',', ' ') . $meausure;
                    ?>
                    <div class="col-md-2 col-xs-4 products__filters-column bx-filter-parameters-box">
                        <span class="bx-filter-container-modef" style="display: none"></span>
                        <div class="products__filters-header">
                            <div class="products__filters-caption">Цена</div>
                        </div>
                        <div class="products__filters-body">
                            <div class="products__filters-price">
                                <label for="<? echo $arItem["VALUES"]["MIN"]["CONTROL_ID"] ?>">От</label>
                                <div class="bx-filter-input-container">
                                    <input
                                            data-measure="<?=$meausure?>"
                                            autocomplete="off"
                                            placeholder="<?=$placeholder['MIN']?>"
                                            class="form__input start-price"
                                            type="text"
                                            name="<? echo $arItem["VALUES"]["MIN"]["CONTROL_NAME"] ?>"
                                            id="<? echo $arItem["VALUES"]["MIN"]["CONTROL_ID"] ?>"
                                            value="<? echo $arItem["VALUES"]["MIN"]["HTML_VALUE"] ? $arItem["VALUES"]["MIN"]["HTML_VALUE"] : ''/*$arItem["VALUES"]["MIN"]["VALUE"]*/ ?>"
                                            onkeyup="smartFilter.keyup(this)"
                                    />
                                </div>
                            </div>
                            <div class="products__filters-price">
                                <label for="<? echo $arItem["VALUES"]["MAX"]["CONTROL_ID"] ?>">До</label>
                                <div class="bx-filter-input-container">
                                    <input
                                            data-measure="<?=$meausure?>"
                                            autocomplete="off"
                                            class="form__input end-price"
                                            placeholder="<?=$placeholder['MAX']?>"
                                            type="text"
                                            name="<? echo $arItem["VALUES"]["MAX"]["CONTROL_NAME"] ?>"
                                            id="<? echo $arItem["VALUES"]["MAX"]["CONTROL_ID"] ?>"
                                            value="<? echo $arItem["VALUES"]["MAX"]["HTML_VALUE"] ? $arItem["VALUES"]["MAX"]["HTML_VALUE"] : ''/*$arItem["VALUES"]["MAX"]["VALUE"]*/ ?>"
                                            onkeyup="smartFilter.keyup(this)"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                <? }
            } ?>
            <? foreach ($arResult['FILTERS'] as $key):
                $arItem = $arResult["ITEMS"][$key];
                if (empty($arItem["VALUES"]) || isset($arItem["PRICE"])) continue;
                if(count($arItem["VALUES"]) == 1) continue; //одно не показываем
                $is_checked_exists = false;
                foreach ($arItem["VALUES"] as $val => $ar) {
                    if($ar["CHECKED"]) {
                        $is_checked_exists = true;
                        break;
                    }
                }
                ?>
                <div class="col-md-2 col-xs-4 products__filters-column bx-filter-parameters-box">
                    <div class="products__filters-header">
                        <span class="bx-filter-container-modef" style="display: none"></span>
                        <div class="products__filters-caption"><?= manageTitle($arItem["NAME"]) ?></div>
                        <button onclick="smartFilter.keyup(this)" type="button" class="products__filters-clear icon-clear<?if(!$is_checked_exists) echo' hidden'?>"></button>
                    </div>
                    <div class="products__filters-body ">
                        <? if ($arItem["DISPLAY_TYPE"] == 'F'):
                            $totalItems = count($arItem["VALUES"]);
                            $rowsInColumn = ceil($totalItems / 2);
                            ?>
                            <div class="products__filters-list" style="--rows-in-column: <?= $rowsInColumn ?>;">
                                <?php foreach ($arItem["VALUES"] as $val => $ar): ?>
                                    <label class="products__filters-item">
                                        <input
                                            data-role="checkbox_<?= $ar["CONTROL_ID"] ?>"
                                            <?= $ar["DISABLED"] ? 'disabled' : '' ?>
                                            class="products__filters-input hidden"
                                            type="checkbox"
                                            value="<?php echo $ar["HTML_VALUE"] ?>"
                                            name="<?php echo $ar["CONTROL_NAME"] ?>"
                                            id="<?php echo $ar["CONTROL_ID"] ?>"
                                            <?php echo $ar["CHECKED"] ? 'checked="checked"' : '' ?>
                                            onclick="smartFilter.click(this)"
                                        />
                                        <span> <?= $ar["VALUE"]; ?> </span>
                                    </label>
                                <? endforeach; ?>
                            </div>
                        <? endif; ?>
                    </div>
                </div>
            <? endforeach ?>
        </div>
        <a id="set_filter"></a><a id="del_filter"></a>
        <div style="display: none">
            <div class="bx-filter-popup-result <? if ($arParams["FILTER_VIEW_MODE"] == "VERTICAL") echo $arParams["POPUP_POSITION"] ?>"
                 id="modef" <? if (!isset($arResult["ELEMENT_COUNT"])) echo 'style="display:none"'; ?>
                 style="display: inline-block;">
                <? echo GetMessage("CT_BCSF_FILTER_COUNT", array("#ELEMENT_COUNT#" => '<span id="modef_num">' . intval($arResult["ELEMENT_COUNT"]) . '</span>')); ?>
                <span class="arrow"></span>
                <br/>
                <a href="<? echo $arResult["FILTER_URL"] ?>"
                   target=""><? echo GetMessage("CT_BCSF_FILTER_SHOW") ?></a>
            </div>
        </div>
    </form>
    <script type="text/javascript">
        var smartFilter = new JCSmartFilter('<?echo CUtil::JSEscape($arResult["FORM_ACTION"])?>', '<?=CUtil::JSEscape($arParams["FILTER_VIEW_MODE"])?>', <?=CUtil::PhpToJSObject($arResult["JS_FILTER_PARAMS"])?>);
    </script>
<? } ?>