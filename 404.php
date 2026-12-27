<?php
include_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/urlrewrite.php');
CHTTP::SetStatus("404 Not Found");
@define("ERROR_404", "Y");
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("404 Not Found");
?>
    <main class="page">
        <section class="error-page">
            <div class="error-page__container">
                <div class="row">
                    <div class="col-md-7 offset-md-1">
                        <h1 class="error-page__title title">Ошибка 404</h1>
                    </div>
                    <div class="col-sm-6 offset-sm-2">
                        <p class="error-page__text">Запрашиваемой страницы не существует. Возможно, она была удалена или
                            устарела, либо был введён неверный адрес в адресной строке.</p>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 offset-sm-2">
                        <a href="/" class="error-page__btn btn btn-primary">ПЕРЕЙТИ НА ГЛАВНУЮ</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>