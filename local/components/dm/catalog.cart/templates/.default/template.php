<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
/**
 * @var $arResult
 * @var $arParams
 * @var $APPLICATION
 */
global $arFilterCart;
$amount = count($arResult['CART_ITEMS']);
$arFilterCart = [
    '=ACTIVE' => 'Y',
    '=ID' => $arResult['CART_ITEMS'],
];
?>
<main class="page">
    <section class="cart">
        <div class="cart__container">
            <div class="cart__content<?if(!$amount)echo' hidden'?>">
                <div class="products__cards">
                    <div class="row">
                        <div class="col-8">
                            <a href="#" class="products__share">Поделиться корзиной ↽</a>
                        </div>
                        <? if ($amount > 0) {?>
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:catalog.section",
                                "",
                                array(
                                    "IBLOCK_TYPE" => 'catalog',
                                    "IBLOCK_ID" => $arParams['IBLOCK_ID'],
                                    "FILTER_NAME" => 'arFilterCart',
                                    "PAGE_ELEMENT_COUNT" => 500,
                                )
                            ); ?>
                        <? } ?>
                    </div>
                </div>
                <form action="/ajax/order.php" class="cart__form form" method="post">
                    <div class="row">
                        <div class="col-xl-2 offset-xl-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Имя*:</div>
                            <div class="form__field">
                                <input type="text" name="custom_name" data-required="" class="form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                                <div class="form__error">Введите ваше имя</div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Электронная почта*:</div>
                            <div class="form__field">
                                <input type="email" name="custom_email" data-required="" class="form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                                <div class="form__error">Введите правильный e-mail</div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Телефон:</div>
                            <div class="form__field">
                                <input type="tel" name="custom_phone" class="form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                                <div class="form__error">Введите правильный телефон</div>
                            </div>
                        </div>
                    </div>
                    <div class="cart__form-footer">
                        <div class="row">
                            <div class="col-xl-2 col-sm-4 col-8">
                                <a href="/cart/pdf_generate/" target="_blank" class="btn btn-primary download-btn">СКАЧАТЬ PDF</a>
                            </div>
                            <div class="col-xl-2 col-sm-4 col-8">
                                <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ ЗАПРОС</button>
                                <label class="checkbox">
                                    <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                    <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="cart__empty<?if($amount)echo' hidden'?>">
                <div class="row">
                    <div class="col-md-7 offset-md-1">
                        <h1 class="title">Корзина пуста</h1>
                    </div>
                    <div class="col-sm-6 offset-sm-2">
                        <p>Сейчас здесь пусто, так как вы не добавили ни одного материала. <br/>Для добавления материалов перейдите в наш каталог.</p>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 offset-sm-2">
                        <a href="/materials/" class="btn btn-primary">ПЕРЕЙТИ В КАТАЛОГ</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
