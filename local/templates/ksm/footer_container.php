<?php
$phone_number = \Bitrix\Main\Config\Option::get("askaron.settings", "UF_PHONE");
?>
<footer class="footer">
    <div class="footer__container">
        <div class="row">
            <div class="col-md-1 col-xs-2 col-4 order-xs-first order-2 pc-none">
                <a href="https://kcm-stroy.ru/" target="_blank" class="footer__caption footer-catalog font-bold"> Полный каталог строительных материалов <span class="text-nowrap">«КСМ—Строй»</span>
                </a>
            </div>
            <div class="col-md-1 col-xs-2 col-4 order-xs-0 order-1">
                <h2 class="footer__caption font-bold pc-only">Каталог материалов</h2>
                <a href="https://kcm-stroy.ru/" class="footer__logo" target="_blank">
                    <img src="/img/logo.svg" alt="logo">
                </a>
            </div>
            <div class="col-lg-2 col-md-6 col-xs-4 col-8 offset-md-1 order-lg-0 order-first">
                <h2 class="footer__caption font-bold">Поиск по сайту</h2>
                <form action="/search/index.php" class="footer__form form" method="get">
                    <div class="form__field">
                        <input type="text" name="q" autocomplete="off" class="form__input">
                        <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                    </div>
                </form>
                <a href="https://ermolaevbureau.com/" target="_blank" class="footer__design tablet-only">Дизайн: Ermolaev Bureau ↽</a>
            </div>
            <div class="col-lg-2 col-md-3 col-xs-4 col-8 offset-lg-0 offset-md-1 order-xs-0 order-4">
                <h2 class="footer__caption font-bold">©2002&ndash;<?=date('Y')?>, Торговый дом «К.С.М.»</h2>
                <address class="footer__address">
                    <?
                    $address_url = \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_ADDR_URL");
                    ?>
                    <a href="<?=$address_url?>" target="_blank">
                        <?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_ADDRESS")?>
                    </a>
                </address>
                <a href="/privacy/" class="footer__privacy" target="_blank">Политика персональных данных</a>
                <a href="https://ermolaevbureau.com/" target="_blank" class="footer__design mobile-only">Дизайн: Ermolaev Bureau ↽</a>
            </div>
            <div class="col-lg-1 col-xs-2 col-4 order-xs-0 order-3">
                <h2 class="footer__caption font-bold">Контакты</h2>
                <div class="footer__contacts">
                    <a href="#overlay" data-modal="feedback" class="footer__contacts-link">Обратная связь</a>
                    <a href="tel:+<?=NormalizePhone($phone_number)?>" class="footer__contacts-link"><?=$phone_number?></a>
                    <a href="mailto:<?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_EMAIL");?>" class="footer__contacts-link link-underline"><?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_EMAIL");?></a>
                </div>
            </div>
            <div class="col-md-1 col-xs-2 col-4 order-md-0 order-xs-first order-2">
                <h2 class="footer__caption font-bold">Соцсети</h2>
                <div class="footer__contacts">
                    <a href="<?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_TELEGRAM");?>" target="_blank" class="footer__contacts-link">Telegram ↽</a>
                    <a href="<?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_VK");?>" target="_blank" class="footer__contacts-link">Vkontakte ↽</a>
                    <a href="<?echo \Bitrix\Main\Config\Option::get( "askaron.settings", "UF_YOUTUBE");?>" target="_blank" class="footer__contacts-link">Youtube ↽</a>
                </div>
            </div>
        </div>
    </div>
</footer>
