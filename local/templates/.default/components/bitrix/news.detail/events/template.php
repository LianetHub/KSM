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

global $PICSIZES;
?>
<main class="page">
    <section class="events">
        <div class="events__container">
            <div class="events__block event">
                <div class="row">
                    <?if(!empty($arResult['PROPERTIES']['FILES']['VALUE'])) { ?>
                    <div class="col-md-4 col-8">
                        <div class="events__slider slider swiper">
                            <div class="swiper-wrapper">
                                <?foreach ($arResult['PROPERTIES']['FILES']['VALUE'] as $picture_id) { ?>
                                    <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                        [
                                            'ID' => $picture_id,
                                            'ALT' => $arResult['NAME'],
                                            'INSERT_VIDEO' => 'Y',
                                            'PICTURE_CLASS' => 'slider__slide swiper-slide',
                                            'SET' => $PICSIZES['product_slider'],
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
                    <? } ?>
                    <div class="col-md-4 col-8">
                        <div class="event__info text-block">
                            <time datetime="2023-01-10" class="event__time"><?= date('d.m.Y', strtotime($arResult['ACTIVE_FROM'])) ?></time>
                            <h1 class="event__title"><?=Typo($arResult['NAME'])?></h1>
                            <?if($arResult['PROPERTIES']['DESCRIPTION']['VALUE']) { ?>
                                <div class="event__tagline font-medium"><?= Typo($arResult['PROPERTIES']['DESCRIPTION']['VALUE'])?></div>
                            <? } ?>
                            <div class="event__body">
                                <?=(!empty($arResult['PROPERTIES']['CONTENT']['~VALUE'])) ? Typo($arResult['PROPERTIES']['CONTENT']['~VALUE']['TEXT']) : ''?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="events__block">
                <h2 class="events__title title"> Другие события </h2>
                <div class="events__content">
                    <div class="row">
                        <?
                        global $arFilterMore;
                        $arFilterMore['!ID'] = $arResult['ID'];
                        ?>
                        <?$APPLICATION->IncludeComponent(
                            "bitrix:news.list",
                            "events",
                            Array(
                                "IBLOCK_TYPE" => 'content',
                                "IBLOCK_ID" => 3,
                                "NEWS_COUNT" => 8,
                                "SORT_BY1" => 'DATE_ACTIVE_FROM',
                                "SORT_ORDER1" => 'DESC',
                                "SORT_BY2" => 'SORT',
                                "SORT_ORDER2" => 'DESC',
                                "FIELD_CODE" => 'NAME',
                                "PROPERTY_CODE" => array('FILES'),
                                "SET_TITLE" => "N",
                                "SET_LAST_MODIFIED" => 'N',
                                "INCLUDE_IBLOCK_INTO_CHAIN" => 'N',
                                "FILTER_NAME" => 'arFilterMore',
                                "DISPLAY_BOTTOM_PAGER" => 'N',
                            ),
                            $component
                        );?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>