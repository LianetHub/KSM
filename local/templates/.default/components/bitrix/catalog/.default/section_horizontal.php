<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;

/**
 * @global CMain $APPLICATION
 * @var CBitrixComponent $component
 * @var array $arParams
 * @var array $arResult
 * @var array $arCurSection
 */

global $arFilter;
$ajax = $_REQUEST['ajax'] == 'Y';
if($ajax) {
    $APPLICATION->RestartBuffer();
    global $NavNum;
    $NavNum = 0;
    ob_start();
    include ($_SERVER['DOCUMENT_ROOT'].'/includes/tmpl/smart.filter.php');
    $filter_text = ob_get_contents();
    ob_get_clean();
    include ($_SERVER['DOCUMENT_ROOT'].'/includes/tmpl/section_list.php');
    die;
}
?>
<main class="page">
    <section class="products">
        <div class="products__container">
            <?include ($_SERVER['DOCUMENT_ROOT'].'/includes/tmpl/smart.filter.php')?>
            <div class="products__body">
                <h1 class="products__title title"><?=$arResult['CUR_SECTION']['NAME']?></h1>
                <div class="products__cards">
                    <div class="row" id="js-materials-loader">
                        <?include ($_SERVER['DOCUMENT_ROOT'].'/includes/tmpl/section_list.php')?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>