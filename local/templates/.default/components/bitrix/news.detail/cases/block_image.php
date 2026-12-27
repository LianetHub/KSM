<div class="article__block lg-offset">
    <div class="row">
        <div class="col-md-6 offset-md-1 col-8">
            <? $APPLICATION->IncludeComponent("dm:show_image", '',
                [
                    'ID' => $block['file']['ID'],
                    'PICTURE_CLASS' => 'article__image',
                    'IS_PREVIEW' => 'Y',
                    'PREVIEW_WIDTH' => 4000,
                    'PREVIEW_HEIGHT' => 4000,
                ]);
            ?>
        </div>
    </div>
</div>