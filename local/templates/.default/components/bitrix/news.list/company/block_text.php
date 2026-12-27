<?if(isset($arItem['PROPERTIES']['CONTENT']['~VALUE']['TEXT'])) {?>
<? $offset = $arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] ? ' '.$arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] : '';?>
<div class="article__block<?=$offset?>">
    <div class="row">
        <div class="col-md-7 offset-md-1 col-8">
            <h2 class="article__title title" id="section<?=$arItem['ID']?>"> <?=$arItem['NAME']?> </h2>
        </div>
        <div class="col-md-5 col-sm-6 col-xs-7 offset-sm-2 offset-xs-1">
            <?if($arItem['PROPERTIES']['NO_ARTICLE_TEXT']['VALUE'] == 'Y') {?>
                <?echo Typo($arItem['PROPERTIES']['CONTENT']['~VALUE']['TEXT']);?>
            <?}else {?>
                <div class="article__text">
                    <?echo Typo($arItem['PROPERTIES']['CONTENT']['~VALUE']['TEXT']);?>
                </div>
            <? } ?>
        </div>
        <?if(isset($arItem['PROPERTIES']['BUTTON']['VALUE_XML_ID'])) {?>
        <div class="col-xl-2 col-lg-3 col-sm-4 col-xs-7 offset-sm-2 offset-xs-1">
            <?switch($arItem['PROPERTIES']['BUTTON']['VALUE_XML_ID']) {
                case 'showroom':
                    echo '<a href="#calendar" data-modal="showroom" class="article__btn btn btn-primary">ПОСЕТИТЬ ШОУРУМ</a>';
                    break;
                case 'callback':
                    echo '<a href="#overlay" data-modal="feedback" class="article__btn btn btn-primary">СВЯЗАТЬСЯ</a>';
                    break;
                case 'calc':
                    echo '<a href="#calendar" data-modal="special" class="article__btn btn btn-primary">ЗАКАЗАТЬ СПЕЦАВТО</a>';
                    break;
                case 'tablet':
                    echo '<a href="#overlay" data-modal="tablet" class="article__btn btn btn-primary">ЗАКАЗАТЬ ПЛАНШЕТ</a>';
                    break;
                case 'mokup':
                    echo '<a href="#overlay" data-modal="tablet" class="article__btn btn btn-primary">ЗАКАЗАТЬ МОКАП</a>';
                    break;
                case 'education':
                    echo '<a href="#calendar" data-modal="education" class="article__btn btn btn-primary">ОСТАВИТЬ ЗАЯВКУ</a>';
                    break;
                case 'calc_project':
                    echo '<a href="#overlay" data-modal="calc" class="article__btn btn btn-primary">РАССЧИТАТЬ ПРОЕКТ</a>';
                    break;
            }
            ?>
        </div>
        <? } ?>
        <?if(!empty($arItem['PROPERTIES']['LIST']['VALUE'])) {?>
            <div class="col-xl-5 col-sm-6 col-xs-7 offset-sm-2 offset-xs-1">
                <ul class="article__list">
                    <?foreach ($arItem['PROPERTIES']['LIST']['VALUE'] as $el) {?>
                    <li class="article__list-item">
                        <?if($el['url']){?><a href="<?=$el['url']?>" target="_blank" class="article__list-link"><? } ?>
                            <?=$el['name']?>
                        <?if($el['url']){?></a><? } ?>
                    </li>
                    <? } ?>
                </ul>
            </div>
        <? } ?>
    </div>
</div>
<? } ?>