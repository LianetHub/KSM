<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?>
<?php
global $APPLICATION, $arSite;
$arSite = CSite::GetByID(SITE_ID)->Fetch();
$is404 = (defined("ERROR_404") && ERROR_404 === "Y");
$header_sm_property = $APPLICATION->GetPageProperty("header_sm");
$header_sm = ($is404 || CSite::InDir('/privacy/')) ? true : false;
CJSCore::Init(array("jquery"));
?><!DOCTYPE html>
<html lang="ru">
<head>
    <title><?php $APPLICATION->ShowTitle()?></title>
    <meta charset="UTF-8">
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="theme-color" content="#000000">
    <!-- favicon -->
    <!-- Open Graph  -->
    <meta property="og:type" content="business.business">
    <meta property="og:title" content="<?php $APPLICATION->ShowTitle()?>">
    <meta property="og:description" content="<?$APPLICATION->ShowProperty('description');?>">
    <meta property="og:url" content="">
    <meta property="og:image" content="<?ShowOg()?>">
    <meta property="og:site_name" content="">
    <meta property="og:locale" content="en_EN">
    <!-- Open Graph  -->
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="<?php $APPLICATION->ShowTitle()?>">
    <meta property="twitter:description" content="<?$APPLICATION->ShowProperty('description');?>">
    <meta property="twitter:site" content="">
    <meta property="twitter:url" content="">
    <meta property="twitter:image:src" content="<?ShowOg()?>">
    <!-- Twitter -->
    <!-- plugnis -->
    <link rel="stylesheet" href="/css/libs/swiper-bundle.min.css?_v=202409171907011">
    <!-- plugnis -->
    <link rel="stylesheet" href="/css/reset.min.css?_v=32323232111">
    <link rel="stylesheet" href="/css/style.min.css?_v=3433343434111">
    <?$APPLICATION->ShowHead();?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-N3GTT5JB');</script>
    <!-- End Google Tag Manager -->
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" data-skip-moving="true">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=112149602', 'ym');

        ym(112149602, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/112149602" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
    <!-- UIS -->
    <script data-skip-moving="true" type="text/javascript" async src="https://app.uiscom.ru/static/cs.min.js?k=EK5VdFuYo8s_8e5ZyPoQbHaTsyOiGrz2"></script>
    <!-- UIS -->
</head>
<?$APPLICATION->ShowPanel()?>
<body<?php if($is404 || CSite::InDir('/search/')){?> class="bg-gray"<?php }?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N3GTT5JB"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="wrapper">
    <header class="header header-static<?php if($header_sm){?> header_sm<?php }?> <?$APPLICATION->ShowProperty('header_sm');?>">
        <div class="header__top"></div>
        <div class="header__wrapper">
            <div class="header__container">
                <div class="row">
                    <div class="col-sm-2 col-xs-1 col-4">
                        <?php
                        // лого в зависимости от странички
                        $cur_page = explode('/', $APPLICATION->GetCurPage(false))[1];
                        if(!$cur_page) $cur_page = 'index';
                        if($is404) $cur_page = '404';
                        $logo_file = $_SERVER['DOCUMENT_ROOT']."/includes/logos/".$cur_page.".php";
                        if(!file_exists($logo_file)) {
                            $cur_page = 'default';
                            $logo_file = $_SERVER['DOCUMENT_ROOT']."/includes/logos/".$cur_page.".php";
                        }
                        require($logo_file);
                        ?>
                    </div>
                    <div class="col-4 mobile-only">
                        <button type="button" aria-label="Открыть меню" class="menu__icon icon-menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                    <div class="col-sm-6 col-xs-7 col-8">
                        <nav aria-label="Меню в шапке" class="header__menu">
                            <?$APPLICATION->AddBufferContent('cartcontent', 'mobile');?>
                            <div class="header__menu-body">
                                <?php $APPLICATION->IncludeComponent(
                                    "bitrix:menu",
                                    "top",
                                    array(
                                        "ROOT_MENU_TYPE" => "top",
                                        "MENU_CACHE_TYPE" => "A",
                                        "MENU_CACHE_TIME" => "36",
                                        "MENU_CACHE_USE_GROUPS" => "Y",
                                        "MENU_THEME" => "site",
                                        "CACHE_SELECTED_ITEMS" => "N",
                                        "MENU_CACHE_GET_VARS" => array(),
                                        "MAX_LEVEL" => "1",
                                        "USE_EXT" => "N",
                                        "DELAY" => "N",
                                        "ALLOW_MULTI_SELECT" => "N",
                                        "CHILD_MENU_TYPE" => ""
                                    )
                                );?>
                                <a href="/cart/" class="header__menu-cart"><?$APPLICATION->AddBufferContent('cartcontent');?></a>
                                <form action="#" class="header__form form mobile-only">
                                    <div class="form__label font-bold">Поиск по сайту</div>
                                    <div class="form__field">
                                        <input type="text" name="search" autocomplete="off" class="form__input">
                                        <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                                    </div>
                                </form>
                            </div>
                            <?$APPLICATION->ShowViewContent('header__menu-list');?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="header header-fixed">
        <div class="header__wrapper">
            <div class="header__container">
                <div class="row">
                    <div class="col-sm-2 col-xs-1 col-4"></div>
                    <div class="col-4 mobile-only ">
                        <button type="button" aria-label="Открыть меню" class="menu__icon icon-menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                    <div class="col-sm-6 col-xs-7 col-8">
                        <nav aria-label="Меню в шапке" class="header__menu">
                            <?$APPLICATION->AddBufferContent('cartcontent', 'mobile');?>
                            <div class="header__menu-body">
                                <?php $APPLICATION->IncludeComponent(
                                    "bitrix:menu",
                                    "top",
                                    array(
                                        "ROOT_MENU_TYPE" => "top",
                                        "MENU_CACHE_TYPE" => "A",
                                        "MENU_CACHE_TIME" => "36",
                                        "MENU_CACHE_USE_GROUPS" => "Y",
                                        "MENU_THEME" => "site",
                                        "CACHE_SELECTED_ITEMS" => "N",
                                        "MENU_CACHE_GET_VARS" => array(),
                                        "MAX_LEVEL" => "1",
                                        "USE_EXT" => "N",
                                        "DELAY" => "N",
                                        "ALLOW_MULTI_SELECT" => "N",
                                        "CHILD_MENU_TYPE" => ""
                                    )
                                );?>
                                <a href="/cart/" class="header__menu-cart"><?$APPLICATION->AddBufferContent('cartcontent');?></a>
                                <form action="#" class="header__form form mobile-only">
                                    <div class="form__label font-bold">Поиск по сайту</div>
                                    <div class="form__field">
                                        <input type="text" name="search" autocomplete="off" class="form__input">
                                        <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                                    </div>
                                </form>
                            </div>
                            <?$APPLICATION->ShowViewContent('header__menu-list');?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>