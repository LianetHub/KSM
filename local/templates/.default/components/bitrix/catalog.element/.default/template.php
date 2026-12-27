<?global $PICSIZES?>
<main class="page">
    <section class="product" data-id="<?=$arResult['ID']?>">
        <div class="product__container">
            <div class="row">
                <div class="col-md-4">
                    <?if(!empty($arResult['PROPERTIES']['ITEM_PICTURE_GALLERY']['VALUE'])) { ?>
                    <div class="product__slider slider swiper">
                        <div class="swiper-wrapper">
                            <?foreach ($arResult['PROPERTIES']['ITEM_PICTURE_GALLERY']['VALUE'] as $picId) { ?>
                            <div class="slider__slide swiper-slide">
                                <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                    [
                                        'ID' => $picId,
                                        'ALT' => $arResult['NAME'],
                                        'SET' => $PICSIZES['product_slider'],
                                    ]);
                                ?>
                            </div>
                            <? } ?>
                        </div>
                        <div class="slider__controls">
                            <div class="slider__prev swiper-button-prev"></div>
                            <div class="slider__pagination swiper-pagination"></div>
                            <div class="slider__next swiper-button-next"></div>
                        </div>
                    </div>
                    <? } ?>

                    <? if (!empty($arResult['RASTVOR'])  && isset($arResult['PROPERTIES']['TIP_KLADKI']['VALUE_XML_ID']) && $arResult['PROPERTIES']['ITEM_PICTURE_KLADKA']['VALUE'] ) {
                        $arPicturesStore = [];
                        // указан ли раствор по умолчанию. Если нет, то серый
                        $default_rastvor = 7475;
                        if($arResult['PROPERTIES']['RASTVOR_DEFAULT']['VALUE']) $default_rastvor = $arResult['PROPERTIES']['RASTVOR_DEFAULT']['VALUE'];
                        ?>
                        <div class="product__options">
                            <h2 class="product__options-title"><?= $arResult['RASTVOR'][$default_rastvor]['NAME'] ?></h2>
                            <div class="product__options-body">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="product__options-visual">
                                            <? if (isset($arResult['PROPERTIES']['TIP_KLADKI']['VALUE_XML_ID'])) { ?>
                                                <div class="product__options-seems">
                                                    <? foreach ($arResult['RASTVOR'] as $key => $rastvor) { ?>
                                                        <?
                                                        $type_kladka = $arResult['PROPERTIES']['TIP_KLADKI']['VALUE_XML_ID'];
                                                        $box = array("width" => 442, "height" => 444);
                                                        $picture = \CFile::ResizeImageGet($rastvor["PROPERTY_PICTURE_{$type_kladka}_VALUE"], $box, BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
                                                        $path_parts = pathinfo($picture);
                                                        $arPicturesStore[$rastvor['ID']] = $path_parts['filename'];
                                                        ?>
                                                        <img src="<?= $picture ?>" title="<?= $rastvor['NAME'] ?>"
                                                             class="product__options-seem<?= ($key == $default_rastvor) ? ' active' : '' ?>"
                                                             alt="seem-color">
                                                    <? } ?>
                                                </div>
                                            <? } ?>
                                            <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                                [
                                                    'ID' => $arResult['PROPERTIES']['ITEM_PICTURE_KLADKA']['VALUE'],
                                                    'ALT' => $arResult['NAME'],
                                                    'SET' => [
                                                        [
                                                            'min_width' => 1024,
                                                            'width' => 1204,
                                                        ],
                                                        [
                                                            'min_width' => 'none',
                                                            'width' => 562,
                                                        ],
                                                    ],
                                                ]);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-2 col-4">
                                        <div class="product__options-colors">
                                            <? foreach ($arResult['RASTVOR'] as $key => $rastvor) { ?>
                                                <label class="product__options-color">
                                                    <input type="radio" checked="" name="product-color"
                                                           value="<?= $arPicturesStore[$rastvor['ID']] ?>"
                                                           class="product__options-input hidden" hidden="">
                                                    <span class="product__options-block">
                                                        <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                                            [
                                                                'ID' => $rastvor['PROPERTY_PICTURE_VALUE'],
                                                                'ALT' => $rastvor['NAME'],
                                                                'IS_PREVIEW' => 'Y',
                                                                'PREVIEW_WIDTH' => 190,
                                                                'PREVIEW_HEIGHT' => 190,
                                                                'IMG_CLASS' => 'cover-image',
                                                            ]);
                                                        ?>
                                                    </span>
                                                </label>
                                            <? } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <? } ?>
                </div>
                <div class="col-md-4">
                    <div class="product__info">
                        <ul class="product__breads">
                            <li class="product__bread">
                                <a href="/materials/" class="product__bread-link">Материалы</a>
                            </li>
                            <li class="product__bread">
                                <a href="<?=$arResult['MAIN_SECTION']['SECTION_PAGE_URL']?>" class="product__bread-link"><?=$arResult['MAIN_SECTION']['NAME']?></a>
                            </li>
                            <? if (!empty($arResult['DISPLAY_PROPERTIES']['PROIZVODITEL']['VALUE'])) { ?>
                                <li class="product__bread">
                                    <span class="product__bread-link"><?= $arResult['DISPLAY_PROPERTIES']['PROIZVODITEL']['DISPLAY_VALUE'] ?></span>
                                </li>
                            <? } ?>
                        </ul>
                        <h1 class="product__title"><?=Typo($arResult['NAME'])?></h1>
                        <div class="product__price">
                            <div class="row">
                                <?if((float)$arResult['PROPERTIES']['PRICE_UNIT']['VALUE'] > 0) {?>
                                <div class="col-xlg-2 col-md-4 col-sm-2 col-4">
                                    <div class="product__price-value"><?=number_format((float)$arResult['PROPERTIES']['PRICE_UNIT']['VALUE'], 2, ',', ' ')?> ₽ / шт.</div>
                                </div>
                                <? } ?>
                                <?if(isset($arResult['PROPERTIES']['PRICE_SQUARE']['VALUE']) && (float)$arResult['PROPERTIES']['PRICE_SQUARE']['VALUE'] > 0) { ?>
                                <div class="col-xlg-2 col-md-4 col-sm-2 col-4">
                                    <div class="product__price-value"><?=number_format((float)$arResult['PROPERTIES']['PRICE_SQUARE']['VALUE'], 2, ',', ' ')?> ₽ / м²</div>
                                </div>
                                <? } ?>
                                <?if(isset($arResult['PROPERTIES']['PRICE_CUBE']['VALUE']) && (float)$arResult['PROPERTIES']['PRICE_CUBE']['VALUE'] > 0) { ?>
                                    <div class="col-xlg-2 col-md-4 col-sm-2 col-4">
                                        <div class="product__price-value"><?=number_format((float)$arResult['PROPERTIES']['PRICE_CUBE']['VALUE'], 2, ',', ' ')?> ₽ / м³</div>
                                    </div>
                                <? } ?>
                            </div>
                        </div>
                        <?php
                        // предварительная обработка характеристик (так же есть зависимость от типа брусчатки)
                        $arChars = modifyChars([
                            'UF_CHARS' =>  $arResult['MAIN_SECTION']['UF_CHARS'],
                            'DISPLAY_PROPERTIES' => $arResult['DISPLAY_PROPERTIES'],
                            'VID' => $arResult['DISPLAY_PROPERTIES']['VID']['VALUE_XML_ID'],
                        ]);
                        $totalItems = count($arChars);
                        $rowsInColumn = ceil($totalItems / 2);
                        ?>
                        <div class="product__props" style="--rows-in-column: <?= $rowsInColumn ?>;">
                            <? foreach ($arChars as $arCharCode) {
                                $arProp = $arResult['DISPLAY_PROPERTIES'][$arCharCode];
                                if (!empty($arProp["DISPLAY_VALUE"])) {
                                    //последняя запятая - единица измерения
                                    $arPropNameMeasure = splitNameAndUnit($arProp["NAME"]);
                                    //у кода товара выводим только последние 5 символов
                                    if ($arCharCode == 'VENDOR_CODE') {
                                        $arProp["DISPLAY_VALUE"] = getLastFiveChars($arProp["DISPLAY_VALUE"]);
                                    }
                                    ?>
                                    <div class="product__props-item">
                                        <?
                                        // Логика такая - если в наименовании характеристики есть слово более 10 букв, добавлять этот класс
                                        $ellipsisClass = '';
                                        if (mb_strlen($arPropNameMeasure['name']) > 10) $ellipsisClass = ' text-ellipsis';
                                        ?>
                                        <div class="product__props-name<?=$ellipsisClass?>" title="<?= manageTitle($arPropNameMeasure['name']) ?>"><?= manageTitle($arPropNameMeasure['name']) ?>:</div>
                                        <div class="product__props-value">
                                            <? if (is_array($arProp["DISPLAY_VALUE"])) {
                                                echo implode(", ", $arProp["DISPLAY_VALUE"]);
                                            } else {
                                                echo modifyCharValue($arProp["DISPLAY_VALUE"], $arProp['CODE']) . $arPropNameMeasure['unit'];
                                            } ?>
                                        </div>
                                    </div>
                                <? } ?>
                            <? } ?>
                        </div>
                        <?
                        $isDesc = trim($arResult['DETAIL_TEXT']) || !empty($arResult['CERTIFICATES']);
                        if ($isDesc) {
                            ?>
                            <div class="product__delete">
                                <div class="row">
                                    <div class="col-sm-4 col-8">
                                        #CART=<?= $arResult['ID'] ?>#
                                    </div>
                                </div>
                            </div>
                            <div class="product__desc">
                                <h2 class="product__desc-caption"> Описание и сертификаты </h2>
                                <div class="product__desc-text text-block">
                                    <?= TypoDetail($arResult['DETAIL_TEXT']) ?>
                                    <? /*if(!empty($arResult['PROPERTIES']['CONTENT']['VALUE'])) {
                                    $content = $arResult['PROPERTIES']['CONTENT']['~VALUE']['TEXT'];
                                    # убираем br в начале и в конце строки.
                                    $content = trim($content);
                                    $content = preg_replace('/^(&nbsp;\s*)+/', '', $content);
                                    $content = preg_replace('/^(<br\s*\/?>\s*)+/', '', $content);
                                    $content = preg_replace('/(\s*<br\s*\/?>)+$/', '', $content);
                                    echo Typo($content);
                                    }*/
                                    ?>
                                </div>
                                <? if (!empty($arResult['CERTIFICATES'])) { ?>
                                    <div class="product__desc-links">
                                        <? foreach ($arResult['CERTIFICATES'] as $key => $cert) { ?>
                                            <a target="_blank" href="<?= $cert['FILE'] ?>" class="product__desc-link">
                                                <span class="font-medium">↓ PDF</span> <?= $cert['UF_NAME'] ?> </a>
                                        <? } ?>
                                    </div>
                                <? } ?>

                                <? if (!empty($arResult['DISPLAY_PROPERTIES']['BIM_MODEL']) || !empty($arResult['DISPLAY_PROPERTIES']['TEXTURA'])) { ?>
                                    <div class="product__desc-links">
                                        <? if (!empty($arResult['DISPLAY_PROPERTIES']['BIM_MODEL'])) { ?>
                                            <a href="<?= CFile::GetPath($arResult['DISPLAY_PROPERTIES']['BIM_MODEL']['FILE_VALUE']['SRC']) ?>"
                                               class="product__desc-link"><span class="font-medium">↓ RFA</span>
                                                BIM-модель </a>
                                        <? } ?>
                                        <? if (!empty($arResult['DISPLAY_PROPERTIES']['TEXTURA'])) { ?>
                                            <a href="<?= CFile::GetPath($arResult['DISPLAY_PROPERTIES']['TEXTURA']['FILE_VALUE']['SRC']) ?>"
                                               class="product__desc-link"><span class="font-medium">↓ JPG</span>
                                                Текстура </a>
                                        <? } ?>
                                    </div>
                                <? } ?>
                            </div>
                        <? } ?>
                        <div class="product__btns">
                            <div class="row">
                                <?
                                if (!$isDesc) {?>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-xlg-4 col-md-8 col-sm-4 col-8">
                                                #CART=<?= $arResult['ID'] ?>#
                                            </div>
                                        </div>
                                    </div>
                                <?}?>
                                <div class="col-xlg-4 col-md-8 col-sm-4 col-8">
                                    <a href="#overlay" data-modal="feedback" class="product__btns-item btn btn-primary"> ЗАКАЗАТЬ ОБРАЗЕЦ </a>
                                </div>
                                <div class="col-xlg-4 col-md-8 col-sm-4 col-8">
                                    <a href="#calendar" data-modal="showroom" class="product__btns-item btn btn-primary"> ПОСЕТИТЬ ШОУРУМ </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>