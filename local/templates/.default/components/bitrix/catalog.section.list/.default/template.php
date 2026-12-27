<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
global $PICSIZES;
?>
<main class="page">
    <section class="products">
        <div class="products__container">
            <h1 class="products__title products__title_lg title">Виды материалов</h1>
            <div class="products__content">
                <div class="row">
                    <? foreach ($arResult['SECTIONS'] as $arSection): ?>
                        <div class="col-md-2 col-4">
                            <a href="<?= $arSection['SECTION_PAGE_URL'] ?>" class="products__category">
                                <span class="products__category-name"><?= mb_strtoupper($arSection['NAME']) ?></span>
                                <span class="products__category-image">
                                    <? $APPLICATION->IncludeComponent("dm:show_image", '',
                                        [
                                            'ID' => $arSection['PICTURE']['ID'],
                                            'ALT' => $arSection['NAME'],
                                            'IMG_CLASS' => 'fade-load-image',
                                            'SET' => $PICSIZES['picture_in_list'],
                                        ]);
                                    ?>
                                </span>
                            </a>
                        </div>
                    <? endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>
