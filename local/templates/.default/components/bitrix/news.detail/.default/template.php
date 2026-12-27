<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
<main class="page">
    <section class="privacy">
        <div class="privacy__container">
            <div class="privacy__content">
                <h1><?=$arResult['NAME']?></h1>
                <?=$arResult['DETAIL_TEXT']?>
            </div>
        </div>
    </section>
</main>
