<? if (!empty($arItem['PROPERTIES']['PICTURES']['VALUE'])) { ?>
    <?global $PICSIZES;?>
    <? $offset = $arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] ? ' '.$arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] : '';?>
    <div class="article__block<?=$offset?>">
        <div class="row">
            <div class="col-md-6 offset-md-1 col-8">
                <div class="article__slider slider swiper">
                    <div class="swiper-wrapper">
                        <? foreach ($arItem['PROPERTIES']['PICTURES']['VALUE'] as $pic_id) { ?>
                            <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                [
                                    'ID' => $pic_id,
                                    'ALT' => $arItem['NAME'],
                                    'PICTURE_CLASS' => 'slider__slide swiper-slide',
                                    'SET' => $PICSIZES['slider_thin'],
                                ]);
                            ?>
                        <? } ?>
                    </div>
                    <div class="slider__controls">
                        <div class="slider__prev swiper-button-prev"></div>
                        <div class="slider__pagination swiper-pagination"></div>
                        <div class="slider__next swiper-button-next"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<? } ?>