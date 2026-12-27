<?global $PICSIZES;?>
<div class="article__block xl-offset">
    <div class="row">
        <?foreach ($block['images'] as $key => $el) {?>
        <div class="col-md-3 col-4<?if($key % 2 == 0)echo' offset-md-1'?>">
            <? $APPLICATION->IncludeComponent("dm:show_image", '',
                [
                    'ID' => $el['file']['ID'],
                    'PICTURE_CLASS' => 'article__image',
                    'SET' => $PICSIZES['gallery_two_collumns'],
                ]);
            ?>
        </div>
        <? } ?>
    </div>
</div>