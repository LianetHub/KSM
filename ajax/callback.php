<?php
use Bitrix\Sale;

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('BX_NO_ACCELERATOR_RESET', true);

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

CModule::IncludeModule("form");

$request = \Bitrix\Main\Context::getCurrent()->getRequest();

// проверяем капчу
$captcha = trim($request['captcha']);
$user_agent = trim($_SERVER['HTTP_USER_AGENT']);
if($captcha != $user_agent) {
    echo \Bitrix\Main\Web\Json::encode([
        'status' => 'error',
        'title' => 'spam',
        'message' => 'Сообщение определено как спам',
    ]);
    die;
}

// ID веб-формы
$FORM_ID = $request['form_id'];
$form_file_field = $request['form_file_field'];
// данные
$form_data = $request->getPostList()->toArray();
$files = $request->getFileList()->toArray();

// обрабатываем файл
if(!empty($files['file'])):
    $form_data[$form_file_field] = $files['file'];
endif;


/**
 * Клиент попросил также отправлять письмо и пользователю, который заполнил форму.
 * Соответственно, отправляем ему письмо на тот email, который он ввел в форму.
 */
$usermail = '';
switch ($FORM_ID) {
    // Обратная связь
    case 1:
        $usermail = $form_data['form_text_2'];
        break;
    // Планшет/мокап
    case 2:
        $usermail = $form_data['form_text_7'];
        break;
    // Расчет проекта
    case 3:
        $usermail = $form_data['form_text_11'];
        break;
    // Форма записи
    case 4:
        $usermail = $form_data['form_text_17'];
        break;
}
// тип записи
$form_value_type = $form_value_date = $form_value_time = '{не указано}';
if ($FORM_ID == 4) {
    $form_value_type = $form_data['form_text_15'];
    $form_value_date = $form_data['form_text_19'];
    $form_value_time = $form_data['form_text_20'];
}

// создадим новый результат
if ($RESULT_ID = CFormResult::Add($FORM_ID, $form_data))
{
    CFormResult::SetEvent($RESULT_ID);
    //CFormResult::Mail($RESULT_ID);

    $rsResult = CFormResult::GetByID($RESULT_ID);
    $arResult = $rsResult->Fetch();
    $rsForm = CForm::GetByID($arResult['FORM_ID']);
    $arForm = $rsForm->Fetch();

    $arAnswersFields = []; $arAnswersFieldsValues = [];
    $arAnswers = CFormResult::GetDataByID($RESULT_ID, array(), $arAnswersFields, $arAnswersFieldsValues);
    $arEventFields = array();
    foreach ($arAnswers as $key => $arAnswer) {
        $arAnswer = array_pop($arAnswer);
        //если файл, то заменяем его на ссылку
        $fieldText = $arAnswer['USER_TEXT'];
        if($arAnswer['USER_FILE_ID']) {
            $filePath = CFile::GetPath($arAnswer['USER_FILE_ID']);
            $fieldText = "<a href='{$filePath}'>{$fieldText}</a>";
        }
        $arEventFields[$arAnswer['SID']] = $fieldText;
    }

    $arEventFields['RS_FORM_NAME'] = $arForm['NAME'];
    $arEventFields['RS_FORM_ID'] = $arForm['ID'];
    $arEventFields['RS_DATE_CREATE'] = $arResult['DATE_CREATE'];

    CEvent::Send($arForm['MAIL_EVENT_TYPE'], 's1', $arEventFields);

    // для некоторых форм отправляем письмо так же и клиенту
    if($FORM_ID == 4 && $usermail) {
        $arEventFields = array();
        $arEventFields['MAIL'] = $usermail;
        $strDatetime = '';
        if($form_value_date) $strDatetime.= $form_value_date;
        if($form_value_time) $strDatetime.= " в {$form_value_time}";
        $arEventFields['DATETIME'] = $strDatetime;

        $post_tmpl = '';
        switch($form_value_type) {
            case 'Спецавто':
                $post_tmpl = 'BACK_TO_USER';
                break;
            case 'Шоурум':
                $post_tmpl = 'BACK_TO_USER_SHOWROOM';
                break;
            case 'Обучение':
                $post_tmpl = 'BACK_TO_USER_OBUCHENIE';
                break;
        }
        CEvent::Send($post_tmpl, 's1', $arEventFields);
    }
    if($FORM_ID == 1 && $usermail) {
        $arEventFields = array();
        $arEventFields['MAIL'] = $usermail;
        CEvent::Send('BACK_TO_USER_FEEDBACK', 's1', $arEventFields);
    }
    if($FORM_ID == 2 && $usermail) {
        $arEventFields = array();
        $arEventFields['MAIL'] = $usermail;
        CEvent::Send('BACK_TO_USER_PLANSHET', 's1', $arEventFields);
    }
    if($FORM_ID == 3 && $usermail) {
        $arEventFields = array();
        $arEventFields['MAIL'] = $usermail;
        CEvent::Send('BACK_TO_USER_PROJECT', 's1', $arEventFields);
    }
}

echo \Bitrix\Main\Web\Json::encode([
    'status' => 'success',
    'title' => 'Спасибо',
    'message' => 'Ваше обращение успешно отправлено!',
]);