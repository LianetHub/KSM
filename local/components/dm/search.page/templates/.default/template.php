<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$q = $arResult['q'];

if(empty($arResult['ITEMS'])) $arResult['AMOUNT'] = 0;

if($arResult['AJAX'] != 'Y') {
?>
<main class="page">
    <section class="search">
        <div class="search__container">
            <div class="search__header">
                <div class="row">
                    <div class="col-8">
                        <h1 class="search__title">Результаты поиска</h1>
                    </div>
                    <div class="col-xxxl-3 col-md-4 col-8">
                        <form action="/search/" class="search__form form">
                            <div class="form__field">
                                <input type="text" name="q" autocomplete="off" class="form__input form__input_lg" value="<?=$q?>">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </form>
                        <div class="search__quantity">Результаты: <?=(int)$arResult['AMOUNT']?></div>
                    </div>
                </div>
            </div>
            <div class="search__body">
                <div class="row" id="js-search-loader">
                    <? } ?>
                    <? if (!empty($arResult['ITEMS'])) {
                        foreach ($arResult['ITEMS'] as $res/*$arSearchItem*/) {
                            //$res = CIBlockElement::GetByID($arSearchItem['ITEM_ID'])->GetNextElement();
                            $arItem = $res->getFields();
                            $arItem['PROPERTIES'] = $res->getProperties();
                            ?>
                            <div class="col-md-2 col-sm-4">
                                <?include ($_SERVER['DOCUMENT_ROOT'].'/includes/tmpl/item.php')?>
                            </div>
                        <? }
                        echo $arResult['NAV_STRING'];
                    } ?>
                    <? if($arResult['AJAX'] != 'Y') { ?>
                </div>
            </div>
        </div>
    </section>
</main>
<? } ?>