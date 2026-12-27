<? global $PICSIZES; ?>
<div class="products__card" data-id="<?=$arItem['ID']?>">
    <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="products__card-image has-hover">
        <picture>
            <?
            $box = $PICSIZES['product']; // настройка размеров картинки
            $picture = \CFile::ResizeImageGet($arItem['PROPERTIES']['ITEM_PICTURE']['VALUE'], $box, BX_RESIZE_IMAGE_PROPORTIONAL, false, false, false, 90)['src'];
            $picture_hover = \CFile::ResizeImageGet($arItem['PROPERTIES']['ITEM_PICTURE_HOVER']['VALUE'], $box, BX_RESIZE_IMAGE_PROPORTIONAL, false, false, false, 90)['src'];
            $picture_webp = US\Helpers\Webp::get($picture);
            $picture_hover_webp = US\Helpers\Webp::get($picture_hover);
            ?>
            <img class="fade-load-image" src="<?=$picture_webp?>" alt="Фото <?=htmlentities($arItem['NAME'])?>">
            <source src="<?=$picture?>" alt="Фото <?=htmlentities($arItem['NAME'])?>">
            <img src="<?=$picture_hover_webp?>" class="hover-img" alt="Фото <?=htmlentities($arItem['NAME'])?> при наведении">
            <source src="<?=$picture_hover?>" class="hover-img" alt="Фото <?=htmlentities($arItem['NAME'])?> при наведении">
        </picture>
    </a>
    <a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="products__card-name font-medium"><?=Typo($arItem['NAME'])?></a>
    <div class="products__card-price">
        <?if(isset($arItem['PROPERTIES']['PRICE_CUBE']['VALUE']) && (float)$arItem['PROPERTIES']['PRICE_CUBE']['VALUE'] > 0) { ?>
            <?=number_format((float)$arItem['PROPERTIES']['PRICE_CUBE']['VALUE'], 2, ',', ' ')?> ₽/м³
        <? } elseif(isset($arItem['PROPERTIES']['PRICE_SQUARE']['VALUE']) && (float)$arItem['PROPERTIES']['PRICE_SQUARE']['VALUE'] > 0) { ?>
            <?=number_format((float)$arItem['PROPERTIES']['PRICE_SQUARE']['VALUE'], 2, ',', ' ')?> ₽/м²
        <? } else { ?>
            <?=number_format((float)$arItem['PROPERTIES']['PRICE_UNIT']['VALUE'], 2, ',', ' ')?> ₽/шт
        <? } ?>
    </div>
    <button type="button" aria-label="Добавить в корзину" class="products__card-btn icon-plus-square {c:<?=$arItem['ID']?>}"></button>
</div>