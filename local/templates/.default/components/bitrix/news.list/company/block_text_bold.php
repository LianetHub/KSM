<?if(isset($arItem['PROPERTIES']['CONTENT']['~VALUE']['TEXT'])) {?>
<? $offset = $arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] ? ' '.$arItem['PROPERTIES']['OFFSET']['VALUE_XML_ID'] : '';?>
<div class="article__block<?=$offset?>">
    <div class="row">
        <div class="col-8 col-xs-7 col-sm-6 col-md-5 offset-xs-1 offset-sm-2">
            <div class="article__text font-medium">
                <?echo Typo($arItem['PROPERTIES']['CONTENT']['~VALUE']['TEXT']);?>
            </div>
        </div>
    </div>
</div>
<?}?>