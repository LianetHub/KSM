<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
?>
<? if ($arResult['ITEMS']): ?>
    <section class="products products_more">
        <div class="products__container">
            <h2 class="products__title title-lg">Похожие материалы</h2>
            <div class="product__cards">
                <div class="row">
                    <? foreach ($arResult['ITEMS'] as $arItem): ?>
                        <div class="col-lg-2 col-xs-4">
                            <? include($_SERVER['DOCUMENT_ROOT'] . '/includes/tmpl/item.php') ?>
                        </div>
                    <? endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<? endif ?>