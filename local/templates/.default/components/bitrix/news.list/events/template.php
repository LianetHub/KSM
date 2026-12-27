<?
/**
 * @global $APPLICATION
 * @var $arResult
 */
global $PICSIZES;
foreach ($arResult['ITEMS'] as $arItem) {
    $imgID = $arItem['PROPERTIES']['PREVIEW']['VALUE'];
    if(!$imgID && isset($arItem['PROPERTIES']['FILES']['VALUE'][0])) {
        $imgID = $arItem['PROPERTIES']['FILES']['VALUE'][0];
    }
    ?>
    <div class="col-lg-2 col-xs-4 col-8">
        <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="events__card">
            <? if (isset($imgID)) { ?>
                <? $APPLICATION->IncludeComponent("dm:show_image", '',
                    [
                        'ID' => $imgID,
                        'ALT' => $arItem['NAME'],
                        'PICTURE_CLASS' => 'events__card-image',
                        'SET' => $PICSIZES['picture_in_list'],
                    ]);
                ?>
            <? } ?>
            <time class="events__card-time"
                  datetime="<?= date('Y-m-d', strtotime($arItem['ACTIVE_FROM'])) ?>"><?= date('d.m.Y', strtotime($arItem['ACTIVE_FROM'])) ?></time>
            <span class="events__card-name font-medium"><?= Typo($arItem['NAME']) ?></span>
        </a>
    </div>
<? } ?>
<?=$arResult['NAV_STRING']?>
