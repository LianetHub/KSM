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
    <div class="article article_case">
        <div class="article__container">
            <?if(!empty($arResult['PROPERTIES']['GALLERY']['VALUE'])):?>
            <div class="article__block">
                <div class="row">
                    <div class="col-8 col-md-7 offset-md-1">
                        <div class="article__slider slider swiper">
                            <div class="swiper-wrapper">
                                <?foreach ($arResult['PROPERTIES']['GALLERY']['VALUE'] as $picID):?>
                                    <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                        [
                                            'ID' => $picID,
                                            'ALT' => $arResult['NAME'],
                                            'PICTURE_CLASS' => 'slider__slide swiper-slide',
                                            'SET' => $PICSIZES['slider'],
                                        ]);
                                    ?>
                                <?endforeach;?>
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
            <?endif;?>
            <div class="article__block sm-offset">
                <div class="row">
                    <div class="col-md-7 offset-md-1 col-8">
                        <h2 class="article__title title"> <?=Typo($arResult['NAME'])?> </h2>
                    </div>
                    <div class="col-md-5 col-sm-6 col-xs-7 offset-sm-2 offset-xs-1">
                        <div class="article__text">
                            <?=isset($arResult['PROPERTIES']['CONTENT']['~VALUE']['TEXT']) ? Typo($arResult['PROPERTIES']['CONTENT']['~VALUE']['TEXT']) : ''?>
                        </div>
                    </div>
                </div>
            </div>
            <?if(isset($arResult['PROPERTIES']['CONTENT_EX']['VALUE'])) {
                $content = json_decode($arResult['PROPERTIES']['CONTENT_EX']['~VALUE'], true);
                foreach ($content['blocks'] as $block) {
                    require("block_{$block['name']}.php");
                }
            } ?>
        </div>
    </div>
</main>