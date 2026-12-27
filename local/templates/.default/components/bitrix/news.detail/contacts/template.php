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
    <section class="contacts">
        <div class="contacts__container">
            <div class="row">
                <? if (!empty($arResult['PROPERTIES']['PICTURES']['VALUE'])) {
                    foreach ($arResult['PROPERTIES']['PICTURES']['VALUE'] as $picture_id) { ?>
                        <div class="col-lg-4 col-8">
                            <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                [
                                    'ID' => $picture_id,
                                    'ALT' => 'Контакты',
                                    'PICTURE_CLASS' => 'contacts__image',
                                    'IS_PREVIEW' => 'Y',
                                    'SET' => $PICSIZES['contacts'],
                                ]);
                            ?>
                        </div>
                    <? }
                } ?>
                <div class="col-lg-4 col-8 order-lg-0 order-1">
                    <h2 class="contacts__title font-bold">Шоурум</h2>
                    <div class="contacts__content">
                        <div class="row">
                            <div class="col-lg-8 col-xs-4">
                                <div class="contacts__desc text-block">
                                    <div class="contacts__caption font-bold"> Как добраться: </div>
                                    <?=Typo($arResult['PROPERTIES']['HOW_TO_GET']['~VALUE']['TEXT'])?>
                                </div>
                            </div>
                            <div class="col-lg-8 col-xs-4">
                                <div class="contacts__blocks text-block">
                                    <div class="row">
                                        <div class="col-md-4 col-8 order-first">
                                            <div class="contacts__caption font-bold"> Адрес шоурума: </div>
                                            <address class="contacts__text"> <?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_ADDRESS2");?> </address>
                                        </div>
                                        <div class="col-md-4 col-8">
                                            <div class="contacts__caption font-bold"> ООО «Торговый дом К.С.М.» </div>
                                            <div class="contacts__text"> ИНН <?echo \COption::GetOptionString( "askaron.settings", "UF_INN");?> / КПП&nbsp;<?echo \COption::GetOptionString( "askaron.settings", "UF_KPP");?> <br> ОГРН <?echo \COption::GetOptionString( "askaron.settings", "UF_OGRN");?> </div>
                                        </div>
                                        <?if(!empty($arResult['PROPERTIES']['SHEDULE']['VALUE'])) { ?>
                                        <div class="col-md-4 col-8 order-md-0 order-first">
                                            <div class="contacts__caption font-bold"> График работы: </div>
                                            <ul class="contacts__worktime">
                                                <?foreach ($arResult['PROPERTIES']['SHEDULE']['VALUE'] as $key=>$value) {?>
                                                <li class="contacts__worktime-item">
                                                    <div class="contacts__worktime-days"> <?=$value?> </div>
                                                    <div class="contacts__worktime-time"> <?=$arResult['PROPERTIES']['SHEDULE']['DESCRIPTION'][$key]?> </div>
                                                </li>
                                                <? } ?>
                                            </ul>
                                        </div>
                                        <? } ?>
                                        <div class="col-md-4 col-8">
                                            <div class="contacts__caption font-bold"> Контакты: </div>
                                            <div class="contacts__text">
                                                <a href="mailto:<?echo \COption::GetOptionString( "askaron.settings", "UF_EMAIL");?>" class="contacts__link"><?echo \COption::GetOptionString( "askaron.settings", "UF_EMAIL");?></a>,
                                                <a href="mailto:<?echo \COption::GetOptionString( "askaron.settings", "UF_EMAIL2");?>"><?echo \COption::GetOptionString( "askaron.settings", "UF_EMAIL2");?></a> <br>
                                                <a href="tel:+<?echo NormalizePhone(\COption::GetOptionString( "askaron.settings", "UF_PHONE"));?>"><?echo \COption::GetOptionString( "askaron.settings", "UF_PHONE");?></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="contacts__btns">
                        <div class="row">
                            <div class="col-xl-4 col-lg-8 col-xs-4 order-md-0 order-1">
                                <a href="#overlay" data-modal="feedback" class="contacts__btn btn btn-primary">СВЯЗАТЬСЯ</a>
                            </div>
                            <div class="col-xl-4 col-lg-8 col-xs-4">
                                <a href="#calendar" data-modal="showroom" class="contacts__btn btn btn-primary">ПОСЕТИТЬ ШОУРУМ</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-4 col-8">
                    <div class="contacts__map" id="map" data-center="<?=$arResult['PROPERTIES']['COORDS']['~VALUE']?>" data-placemark="<?=$arResult['PROPERTIES']['COORDS']['~VALUE']?>"></div>
                </div>
            </div>
        </div>
    </section>
</main>