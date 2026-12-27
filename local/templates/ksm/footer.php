<?include('footer_container.php');?>
</div>
<div id="overlay" class="popup">
    <div class="popup__header">
        <div class="popup__container">
            <div class="row">
                <div class="col-sm-2 col-xs-1 col-4">
                    <div class="header__logo popup__logo logo header__logo_scaled">
                        <svg width="437" viewBox="0 0 437 142" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMinYMin meet">
                            <path d="M46.004 0.800781L25.956 19.5048L46.004 40.0008H40.404L22.26 21.6328H7.7V40.0008H3.5V0.800781H7.7V18.0488H22.148L40.46 0.800781H46.004Z" fill="black"></path>
                            <g class="header__logo-current">
                                <path d="M73.1636 0.132812C87.2746 0.132812 96.0116 8.02881 96.0116 20.5728C96.0116 33.0048 87.2746 40.6768 73.1636 40.6768C58.9956 40.6768 50.2036 33.0048 50.2036 20.5728C50.2036 8.02881 59.1636 0.132812 73.1636 0.132812ZM73.1636 36.9808C84.1956 36.9808 91.6446 31.7168 91.6446 20.5728C91.6446 9.1488 84.1956 3.8288 73.1636 3.8288C61.9076 3.8288 54.5716 9.2608 54.5716 20.5728C54.5716 31.7728 61.8516 36.9808 73.1636 36.9808Z" fill="#1A1818"></path>
                                <path d="M109.451 40.0046H105.252V0.804688H109.451V17.5486H141.371V0.804688H145.571V40.0046H141.371V21.2447H109.451V40.0046Z" fill="#1A1818"></path>
                                <path d="M170.491 40.0046V4.50067H152.571V0.804688H192.611V4.50067H174.691V40.0046H170.491Z" fill="#1A1818"></path>
                                <path d="M226.715 30.0927H199.891L194.852 40.0046H190.091L210.531 0.804688H216.188L236.57 40.0046H231.867L226.715 30.0927ZM201.738 26.5087H224.867L213.331 4.16467H213.163L201.738 26.5087Z" fill="#1A1818"></path>
                                <path d="M285.794 0.804688L265.746 19.5087L285.794 40.0046H280.193L262.05 21.6367H247.49V40.0046H243.29V0.804688H247.49V18.0527H261.938L280.25 0.804688H285.794Z" fill="#1A1818"></path>
                                <path d="M306.514 40.0046V4.50067H288.594V0.804688H328.634V4.50067H310.714V40.0046H306.514Z" fill="#1A1818"></path>
                                <path d="M339.834 0.804688V18.0527H357.641C365.481 18.0527 371.361 21.5247 371.361 29.0847C371.361 36.0847 365.481 40.0046 357.641 40.0046H335.633V0.804688H339.834ZM339.834 36.4207H357.922C362.961 36.4207 366.993 35.2447 366.993 29.0847C366.993 22.9247 362.961 21.6367 357.922 21.6367H339.834V36.4207ZM380.993 40.0046H376.793V0.804688H380.993V40.0046Z" fill="#1A1818"></path>
                            </g>
                            <path d="M41.356 66.5849C39.956 58.8569 32.9 54.8249 23.884 54.8249C12.404 54.8249 5.34798 60.4249 5.34798 71.4569C5.34798 80.9209 10.556 88.0329 23.884 88.0329C34.3 88.0329 40.46 82.7689 41.356 76.4409H45.724C44.548 84.2809 37.996 91.6729 23.772 91.6729C9.04398 91.6729 0.97998 83.7769 0.97998 71.4569C0.97998 60.1449 8.09198 51.1289 23.94 51.1289C36.54 51.1289 44.436 57.7369 45.724 66.5849H41.356Z" fill="black"></path>
                            <path d="M26.516 133.881H23.212L7.812 107.617H7.7V142.001H3.5V102.801H9.436L24.948 129.233H25.116L40.068 102.801H46.004V142.001H41.804V107.113H41.692L26.516 133.881Z" fill="black"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-sm-6 col-xs-7 col-8">
                    <nav class="popup__menu" aria-label="Меню в модальном окне">
                        <div class="popup__menu-body">
                            <ul class="popup__menu-list">
                                <li class="popup__menu-item"><a href="#feedback" class="popup__menu-link">ОБРАТНАЯ СВЯЗЬ</a></li>
                                <li class="popup__menu-item"><a href="#tablet" class="popup__menu-link">ПЛАНШЕТ/МОКАП </a></li>
                                <li class="popup__menu-item"><a href="#calc" class="popup__menu-link">РАСЧЁТ ПРОЕКТА</a></li>
                            </ul>
                        </div>
                        <button aria-label="Закрыть модальное окно" class="popup__close icon-clear"></button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="popup__body">
        <div class="popup__container">
            <form data-form="feedback" action="/ajax/callback.php" class="popup__form">
                <input type="hidden" name="form_id" value="1">
                <div class="row">
                    <div class="col-xl-2 offset-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Имя*:</div>
                        <div class="form__field">
                            <input type="text" name="form_text_1" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите ваше имя</div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Электронная почта*:</div>
                        <div class="form__field">
                            <input type="email" name="form_text_2" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный e-mail</div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Телефон:</div>
                        <div class="form__field">
                            <input type="tel" name="form_text_3" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный телефон</div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-row">
                    <div class="row">
                        <div class="col-xl-4 offset-xl-2 col-8">
                            <div class="form__label font-bold">Текст сообщения:</div>
                            <div class="form__field">
                                <textarea name="form_textarea_4" class="form__textarea"></textarea>
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-bottom">
                    <div class="row">
                        <div class="col-xl-2 col-sm-4 col-8 offset-xl-2">
                            <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ</button>
                            <label class="checkbox">
                                <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
            <form data-form="tablet" action="/ajax/callback.php" class="popup__form">
                <input type="hidden" name="form_id" value="2">
                <div class="row">
                    <div class="col-xl-2 offset-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Имя*:</div>
                        <div class="form__field">
                            <input type="text" name="form_text_6" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите ваше имя</div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Электронная почта*:</div>
                        <div class="form__field">
                            <input type="email" name="form_text_7" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный e-mail</div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Телефон:</div>
                        <div class="form__field">
                            <input type="tel" name="form_text_8" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный телефон</div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-row">
                    <div class="row">
                        <div class="col-xl-4 offset-xl-2 col-8">
                            <div class="form__label font-bold">Текст сообщения:</div>
                            <div class="form__field">
                                <textarea name="form_textarea_9" class="form__textarea"></textarea>
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-bottom">
                    <div class="row">
                        <div class="col-xl-2 col-sm-4 col-8 offset-xl-2">
                            <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ</button>
                            <label class="checkbox">
                                <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
            <form data-form="calc" action="/ajax/callback.php" class="popup__form">
                <input type="hidden" name="form_id" value="3">
                <input type="hidden" name="form_file_field" value="form_file_14">
                <div class="row">
                    <div class="col-xl-2 offset-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Имя*:</div>
                        <div class="form__field">
                            <input type="text" name="form_text_10" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите ваше имя</div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Электронная почта*:</div>
                        <div class="form__field">
                            <input type="email" name="form_text_11" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный e-mail</div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Телефон:</div>
                        <div class="form__field">
                            <input type="tel" name="form_text_12" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный телефон</div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-row">
                    <div class="row">
                        <div class="col-sm-4 offset-xl-2 col-8">
                            <div class="form__label font-bold">Текст сообщения:</div>
                            <div class="form__field">
                                <textarea name="form_textarea_13" class="form__textarea"></textarea>
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                                <div class="form__error">Введите правильный e-mail</div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-sm-4">
                            <div class="form__label font-bold">Файл:</div>
                            <div class="form__field">
                                <label class="form__file">
                                    <input type="file" name="file" class="form__file-input hidden" hidden="">
                                    <span class="form__file-btn btn btn-primary-dashed icon-plus">ПРИКРЕПИТЬ</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-bottom">
                    <div class="row">
                        <div class="col-xl-2 col-sm-4 col-8 offset-xl-2">
                            <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ</button>
                            <label class="checkbox">
                                <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?include('footer_container.php');?>
</div>
<div id="calendar" class="popup">
    <div class="popup__header">
        <div class="popup__container">
            <div class="row">
                <div class="col-sm-2 col-xs-1 col-4">
                    <div class="header__logo popup__logo logo header__logo_scaled">
                        <svg width="442" viewBox="0 0 442 142" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMinYMin meet">
                            <path d="M46.004 0.800781L25.956 19.5048L46.004 40.0008H40.404L22.26 21.6328H7.7V40.0008H3.5V0.800781H7.7V18.0488H22.148L40.46 0.800781H46.004Z" fill="black"></path>
                            <g class="header__logo-current">
                                <path d="M85.3711 29.6795H58.1635L53.0515 39.7221H48.2234L68.9557 0H74.6906L95.3661 39.7221H90.5949L85.3711 29.6795ZM60.0379 26.0476H83.4948L71.7957 3.40492H71.6253L60.0379 26.0476Z" fill="black"></path>
                                <path d="M136.603 39.7221V3.74541H110.475L110.531 11.3497C110.531 31.7206 107.18 39.7221 99.1145 39.7221H97.6377V35.9767H99.1145C103.545 35.9767 106.271 30.0768 106.271 11.3497L106.215 0H140.863V39.7221H136.603Z" fill="black"></path>
                                <path d="M188.235 39.7221H152.793V0H187.553V3.63191H157.053V17.3651H184.94V20.997H157.053V36.0902H188.235V39.7221Z" fill="black"></path>
                                <path d="M202.72 39.7221H198.459V0H202.72V16.9678H235.094V0H239.354V39.7221H235.094V20.7114H202.72V39.7221Z" fill="black"></path>
                                <path d="M291.272 35.9767H296.893V48.8019H292.919V39.7221H252.306V48.8019H248.33V35.9767H251.568C256.566 30.474 257.532 21.5645 257.532 10.6687V0H291.272V35.9767ZM261.792 10.158C261.792 21.6193 260.031 31.5503 256.396 35.9767H287.012V3.74541H261.792V10.158Z" fill="black"></path>
                                <path d="M336.882 29.6795H309.674L304.564 39.7221H299.736L320.466 0H326.203L346.879 39.7221H342.107L336.882 29.6795ZM311.549 26.0476H335.007L323.306 3.40492H323.136L311.549 26.0476Z" fill="black"></path>
                                <path d="M353.695 0H378.46C388.398 0 393.454 3.80216 393.454 11.8605C393.454 19.635 387.49 23.946 378.46 23.946H357.955V39.7221H353.695V0ZM357.955 20.316H375.904C383.854 20.316 389.023 19.2945 389.023 11.8605C389.023 4.14265 383.854 3.63191 375.904 3.63191H357.955V20.316Z" fill="black"></path>
                                <path d="M405.953 0V17.4786H428.842C436.794 17.4786 442.758 20.997 442.758 28.658C442.758 35.7497 436.794 39.7221 428.842 39.7221H401.693V0H405.953ZM405.953 36.0902H429.126C434.238 36.0902 438.327 34.8985 438.327 28.658C438.327 22.4157 434.238 21.1105 429.126 21.1105H405.953V36.0902Z" fill="black"></path>
                            </g>
                            <path d="M41.356 66.5849C39.956 58.8569 32.9 54.8249 23.884 54.8249C12.404 54.8249 5.34798 60.4249 5.34798 71.4569C5.34798 80.9209 10.556 88.0329 23.884 88.0329C34.3 88.0329 40.46 82.7689 41.356 76.4409H45.724C44.548 84.2809 37.996 91.6729 23.772 91.6729C9.04398 91.6729 0.97998 83.7769 0.97998 71.4569C0.97998 60.1449 8.09198 51.1289 23.94 51.1289C36.54 51.1289 44.436 57.7369 45.724 66.5849H41.356Z" fill="black"></path>
                            <path d="M26.516 133.881H23.212L7.812 107.617H7.7V142.001H3.5V102.801H9.436L24.948 129.233H25.116L40.068 102.801H46.004V142.001H41.804V107.113H41.692L26.516 133.881Z" fill="black"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-sm-6 col-xs-7 col-8">
                    <nav class="popup__menu" aria-label="Меню в модальном окне">
                        <div class="popup__menu-body">
                            <ul class="popup__menu-list">
                                <li class="popup__menu-item"><a href="#special" class="popup__menu-link">Спецавтo</a></li>
                                <li class="popup__menu-item"><a href="#showroom" class="popup__menu-link">ШОУРУМ</a></li>
                                <li class="popup__menu-item"><a href="#education" class="popup__menu-link">ОБУЧЕНИЕ</a></li>
                            </ul>
                        </div>
                        <button aria-label="Закрыть модальное окно" class="popup__close icon-clear"></button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="popup__body">
        <div class="popup__container">
            <form data-form="special" action="/ajax/callback.php" class="popup__form">
                <input type="hidden" name="form_id" value="4">
                <input type="hidden" name="form_text_15" value="Спецавто">
                <div class="row">
                    <div class="col-xlg-2 offset-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Имя*:</div>
                        <div class="form__field">
                            <input type="text" name="form_text_16" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите ваше имя</div>
                        </div>
                    </div>
                    <div class="col-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Электронная почта*:</div>
                        <div class="form__field">
                            <input type="email" name="form_text_17" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный e-mail</div>
                        </div>
                    </div>
                    <div class="col-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Телефон:</div>
                        <div class="form__field">
                            <input type="tel" name="form_text_18" <?/*data-required=""*/?> class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный телефон</div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-row daypicker">
                    <div class="row">
                        <div class="col-xlg-2 offset-xlg-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Дата:</div>
                            <div class="form__field">
                                <input type="text" name="form_text_19" readonly="" autocomplete="off" placeholder="Выберите дату ↓" class="date form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                        <div class="col-xlg-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Время:</div>
                            <div class="form__field">
                                <input type="text" name="form_text_20" readonly="" placeholder="Выберите время ↓" class="time form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-bottom">
                    <div class="row">
                        <div class="col-xlg-2 col-sm-4 col-8 offset-xlg-2">
                            <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ</button>
                            <label class="checkbox">
                                <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
            <form data-form="showroom" action="/ajax/callback.php" class="popup__form">
                <input type="hidden" name="form_id" value="4">
                <input type="hidden" name="form_text_15" value="Шоурум">
                <div class="row">
                    <div class="col-xlg-2 offset-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Имя*:</div>
                        <div class="form__field">
                            <input type="text" name="form_text_16" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите ваше имя</div>
                        </div>
                    </div>
                    <div class="col-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Электронная почта*:</div>
                        <div class="form__field">
                            <input type="email" name="form_text_17" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный e-mail</div>
                        </div>
                    </div>
                    <div class="col-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Телефон:</div>
                        <div class="form__field">
                            <input type="tel" name="form_text_18" <?/*data-required=""*/?> class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный телефон</div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-row daypicker">
                    <div class="row">
                        <div class="col-xlg-2 offset-xlg-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Дата:</div>
                            <div class="form__field">
                                <input type="text" name="form_text_19" readonly="" autocomplete="off" placeholder="Выберите дату ↓" class="date form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                        <div class="col-xlg-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Время:</div>
                            <div class="form__field">
                                <input type="text" name="form_text_20" readonly="" placeholder="Выберите время ↓" class="time form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-bottom">
                    <div class="row">
                        <div class="col-xlg-2 col-sm-4 col-8 offset-xlg-2">
                            <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ</button>
                            <label class="checkbox">
                                <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
            <form data-form="education" action="/ajax/callback.php" class="popup__form">
                <input type="hidden" name="form_id" value="4">
                <input type="hidden" name="form_text_15" value="Обучение">
                <div class="row">
                    <div class="col-xlg-2 offset-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Имя*:</div>
                        <div class="form__field">
                            <input type="text" name="form_text_16" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите ваше имя</div>
                        </div>
                    </div>
                    <div class="col-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Электронная почта*:</div>
                        <div class="form__field">
                            <input type="email" name="form_text_17" data-required="" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный e-mail</div>
                        </div>
                    </div>
                    <div class="col-xlg-2 col-sm-4 col-8">
                        <div class="form__label font-bold">Телефон:</div>
                        <div class="form__field">
                            <input type="tel" name="form_text_18" class="form__input form__input_lg">
                            <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            <div class="form__error">Введите правильный телефон</div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-row daypicker">
                    <div class="row">
                        <div class="col-xlg-2 offset-xlg-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Дата:</div>
                            <div class="form__field">
                                <input type="text" name="form_text_19" readonly="" autocomplete="off" placeholder="Выберите дату ↓" class="date form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                        <div class="col-xlg-2 col-sm-4 col-8">
                            <div class="form__label font-bold">Время:</div>
                            <div class="form__field">
                                <input type="text" name="form_text_20" readonly="" placeholder="Выберите время ↓" class="time form__input form__input_lg">
                                <button type="button" tabindex="-1" class="form__field-clear icon-clear"></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup__form-bottom">
                    <div class="row">
                        <div class="col-xlg-2 col-sm-4 col-8 offset-xlg-2">
                            <button formnovalidate type="submit" disabled="" class="btn btn-primary">ОТПРАВИТЬ</button>
                            <label class="checkbox">
                                <input type="checkbox" name="nda" class="checkbox__input hidden" hidden="">
                                <span class="checkbox__content"> Я СОГЛАСЕН&nbsp;С <a href="/privacy/" target="_blank">ПОЛИТИКОЙ ПЕРСОНАЛЬНЫХ&nbsp;ДАННЫХ</a></span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?include('footer_container.php');?>
</div>
<div id="thanks" class="popup popup-thanks">
    <div class="popup__container">
        <div class="popup__thanks-logo">
            <img src="/img/thanks-logo.svg" alt="logo">
        </div>
        <button aria-label="Закрыть модальное окно" class="popup__close icon-clear"></button>
    </div>
</div>
<!-- plugnis -->
<?php
Bitrix\Main\Page\Asset::getInstance()->setJsToBody(true);
Bitrix\Main\Page\Asset::getInstance()->addJs('/js/libs/swiper-bundle.min.js');
Bitrix\Main\Page\Asset::getInstance()->addJs('/js/libs/gsap.min.js');
Bitrix\Main\Page\Asset::getInstance()->addJs('/js/libs/ScrollTrigger.min.js');
?>
<?php if(CSite::InDir('/contacts/')) {?>
    <script src="https://api-maps.yandex.ru/2.0/?load=package.standard,package.geoObjects&amp;lang=ru-RU&_v=20241028195404" type="text/javascript"></script>
<?php } ?>
<?php
Bitrix\Main\Page\Asset::getInstance()->addJs('/js/app.min.js?v=20241028195404121');
Bitrix\Main\Page\Asset::getInstance()->addJs('/js/config.js');
Bitrix\Main\Page\Asset::getInstance()->addJs('/js/script.js');
?>
</body>

</html>