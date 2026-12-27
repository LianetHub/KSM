<?
$path_parts = pathinfo($arResult['ORIGINAL_SRC']);
?>
<picture<?if($arResult['PICTURE_CLASS']){?> class="<?=$arResult['PICTURE_CLASS']?>"<?}?>>
    <?if($path_parts['extension'] != 'webp'):?>
    <source srcset="<?=$arResult['SRC']?>" type="image/webp">
    <?endif?>
    <img src="<?=$arResult['ORIGINAL_SRC']?>"<?if($arResult['IMG_CLASS']){?> class="<?=$arResult['IMG_CLASS']?>"<?}?> alt="<?= $arResult['ALT'] ?>" itemprop="image">
</picture>