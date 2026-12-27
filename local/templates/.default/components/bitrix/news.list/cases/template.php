<?global $PICSIZES;?>
<? foreach ($arResult['ITEMS'] as $arItem) { ?>
    <div class="col-lg-2 col-xs-4">
        <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="cases__item">
            <span class="cases__item-image">
                <? $APPLICATION->IncludeComponent("dm:show_image", '',
                    [
                        'ID' => $arItem['PROPERTIES']['PICTURE']['VALUE'],
                        'ALT' => $arItem['NAME'],
                        'SET' => $PICSIZES['cases_list'],
                    ]);
                ?>
            </span>
            <span class="cases__item-desc">
                <span class="cases__item-name"><?=Typo($arItem['NAME'])?></span>
                <span class="cases__item-project"><?=isset($arItem['PROPERTIES']['NAME_OF_BURO']['VALUE']) ? Typo($arItem['PROPERTIES']['NAME_OF_BURO']['VALUE']) : ''?></span>
            </span>
        </a>
    </div>
<? } ?>
<?=$arResult['NAV_STRING']?>