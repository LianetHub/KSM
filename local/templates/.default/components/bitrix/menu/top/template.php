<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<ul class="header__menu-list">
    <?php foreach ($arResult as $arItem):?>
    <li class="header__menu-item">
        <a href="<?=$arItem['LINK']?>" class="header__menu-link font-medium<?php if($arItem['SELECTED']):?> active<?php endif;?>">
            <?=mb_strtoupper($arItem['TEXT'])?>
        </a>
    </li>
    <?php endforeach;?>
</ul>