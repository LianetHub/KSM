<?$this->SetViewTarget('header__menu-list');?>
<ul class="header__menu-list">
    <?foreach ($arResult['ITEMS'] as $arItem):?>
        <?if($arItem['PROPERTIES']['MENU']['VALUE'] == 'Y'):?>
            <li class="header__menu-item"><a href="#section<?=$arItem['ID']?>" class="header__menu-link"><?=mb_strtoupper($arItem['PROPERTIES']['MENU_TITLE']['VALUE'])?></a></li>
        <?endif;?>
    <?endforeach;?>
</ul>
<?$this->EndViewTarget();?>
<main class="page">
    <div class="article">
        <div class="article__container">
            <?foreach ($arResult['ITEMS'] as $arItem):?>
                <?
                $typeBlock = $arItem['PROPERTIES']['TYPE']['VALUE_XML_ID'];
                require("block_{$typeBlock}.php");
                ?>
            <?endforeach;?>
        </div>
    </div>
</main>