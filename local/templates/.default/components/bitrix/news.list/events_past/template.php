<? if (!empty($arResult['ITEMS']) && count($arResult['ITEMS']) > 1) { ?>
    <div class="events__block lg-offset">
        <h2 class="events__title title"> Предстоящие </h2>
        <div class="events__items">
            <div class="row">
                <? foreach ($arResult['ITEMS'] as $arItem) { ?>
                    <div class="col-lg-2 col-xs-4 col-8">
                        <div class="events__item">
                            <time datetime="<?= date('Y-m-d', strtotime($arItem['PROPERTIES']['DATE']['VALUE'])) ?>"
                                  class="events__item-time"><?= $arItem['PROPERTIES']['DATE']['VALUE'] ?></time>
                            <span class="events__item-name font-medium"><?= Typo($arItem['NAME']) ?></span>
                            <p class="events__item-desc"><?= $arItem['PROPERTIES']['CONTENT']['VALUE'] ?></p>
                            <?if($arItem['PROPERTIES']['EVENT_TYPE']['VALUE_XML_ID'] == 'reg'):?><a href="<?=$arItem['PROPERTIES']['URL']['VALUE']?>" target="_blank" class="events__item-reg">Регистрация на событие ↽ </a><?endif?>
                            <?if($arItem['PROPERTIES']['EVENT_TYPE']['VALUE_XML_ID'] == 'free'):?><div class="events__item-reg"> Вход свободный </div><?endif?>
                        </div>
                    </div>
                <? } ?>
            </div>
        </div>
    </div>
<? } ?>