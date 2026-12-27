<?if(!empty($arItem['PROPERTIES']['PICTURES']['VALUE'])) {?>
<?global $PICSIZES;?>
<? $offset = $arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] ? ' '.$arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] : '';?>
<div class="article__block<?=$offset?>">
    <div class="row">
        <?foreach ($arItem['PROPERTIES']['PICTURES']['VALUE'] as $key => $pic_id) {?>
        <div class="col-md-3 col-4<?if($key % 2 == 0)echo' offset-md-1'?>">
            <? $APPLICATION->IncludeComponent("dm:show_image", '',
                [
                    'ID' => $pic_id,
                    'ALT' => $arItem['NAME'],
                    'PICTURE_CLASS' => 'article__image',
                    'SET' => $PICSIZES['gallery_two_collumns'],
                ]);
            ?>
        </div>
        <? } ?>
    </div>
</div>
<? } ?>