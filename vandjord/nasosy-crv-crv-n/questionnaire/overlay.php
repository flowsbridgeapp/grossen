<?php
/**
 * questionnaire/overlay.php
 * Оверлей «Опросный лист» для страницы CRV.
 * Подключается из index.php перед footer.php.
 */
$vjq_pdf_path = 'documents/cr_опросный_лист.pdf';
?>
<div class="vjq-overlay"
     id="vjqOverlay"
     aria-hidden="true"
     aria-labelledby="vjqTitle"
     data-api-url="api/submit_questionnaire.php">

    <div class="vjq-backdrop" data-vjq-close></div>

    <div class="vjq-modal" role="dialog" aria-modal="true">

        <!-- HEADER -->
        <header class="vjq-header">
            <div>
                <h2 class="vjq-title" id="vjqTitle">Опросный лист</h2>
                <p class="vjq-subtitle">
                    Центробежные насосы для систем водоснабжения, отопления, вентиляции,
                    кондиционирования и промышленного производства
                </p>
            </div>
            <button type="button" class="vjq-close" data-vjq-close aria-label="Закрыть">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </header>

        <!-- BODY -->
        <div class="vjq-body">

            <!-- ============ FORM VIEW ============ -->
            <div id="vjqFormView">
                <form id="vjqForm" autocomplete="on">

                    <!-- 1. Организация -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Информация об организации</h3>
                        <div class="vjq-grid vjq-grid--2">
                            <label class="vjq-field">
                                <span class="vjq-field__label">Организация</span>
                                <input type="text" name="organization" class="vjq-input"
                                       autocomplete="organization">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Телефон</span>
                                <input type="tel" name="phone" class="vjq-input"
                                       autocomplete="tel" placeholder="+7 ___ ___-__-__">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">E-mail</span>
                                <input type="email" name="email" class="vjq-input"
                                       autocomplete="email">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">ФИО и должность</span>
                                <input type="text" name="contact_person" class="vjq-input"
                                       autocomplete="name">
                            </label>
                            <label class="vjq-field vjq-field--full">
                                <span class="vjq-field__label">Адрес</span>
                                <input type="text" name="address" class="vjq-input"
                                       autocomplete="street-address">
                            </label>
                            <label class="vjq-field vjq-field--full">
                                <span class="vjq-field__label">Наименование и адрес объекта</span>
                                <input type="text" name="object_name" class="vjq-input">
                            </label>
                        </div>
                    </section>

                    <!-- 2. Параметры насоса -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Параметры насоса</h3>

                        <div class="vjq-field vjq-field--full" style="margin-bottom:18px;">
                            <span class="vjq-field__label">Тип насоса</span>
                            <div class="vjq-radio-group">
                                <label class="vjq-radio">
                                    <input type="radio" name="pump_type" value="TPV">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Вертикальный одноступенчатый типа «инлайн» (TPV)</span>
                                </label>
                                <label class="vjq-radio">
                                    <input type="radio" name="pump_type" value="VCM">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Горизонтальный моноблочный многоступенчатый (VCM)</span>
                                </label>
                                <label class="vjq-radio">
                                    <input type="radio" name="pump_type" value="CRV">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Вертикальный многоступенчатый типа «инлайн» (CRV)</span>
                                </label>
                                <label class="vjq-radio">
                                    <input type="radio" name="pump_type" value="NBV">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Горизонтальный моноблочный одноступенчатый (NBV)</span>
                                </label>
                                <label class="vjq-radio">
                                    <input type="radio" name="pump_type" value="VNK">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Горизонтальный консольный одноступенчатый (VNK)</span>
                                </label>
                            </div>
                        </div>

                        <div class="vjq-subsection">
                            <h4 class="vjq-subsection__title">Производительность</h4>
                            <div class="vjq-grid vjq-grid--3">
                                <label class="vjq-field">
                                    <span class="vjq-field__label">Минимальная</span>
                                    <div class="vjq-input-wrap">
                                        <input type="number" name="flow_min" class="vjq-input"
                                               step="0.1" min="0">
                                        <span class="vjq-input-suffix">м³/ч</span>
                                    </div>
                                </label>
                                <label class="vjq-field">
                                    <span class="vjq-field__label">Номинальная</span>
                                    <div class="vjq-input-wrap">
                                        <input type="number" name="flow_nom" class="vjq-input"
                                               step="0.1" min="0">
                                        <span class="vjq-input-suffix">м³/ч</span>
                                    </div>
                                </label>
                                <label class="vjq-field">
                                    <span class="vjq-field__label">Максимальная</span>
                                    <div class="vjq-input-wrap">
                                        <input type="number" name="flow_max" class="vjq-input"
                                               step="0.1" min="0">
                                        <span class="vjq-input-suffix">м³/ч</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="vjq-grid vjq-grid--3">
                            <label class="vjq-field">
                                <span class="vjq-field__label">Требуемое давление на выходе (без подпора)</span>
                                <div class="vjq-input-wrap">
                                    <input type="number" name="pressure_outlet" class="vjq-input"
                                           step="0.1" min="0">
                                    <span class="vjq-input-suffix">бар</span>
                                </div>
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Давление на входе в насос</span>
                                <div class="vjq-input-wrap">
                                    <input type="number" name="pressure_inlet" class="vjq-input"
                                           step="0.1" min="0">
                                    <span class="vjq-input-suffix">бар</span>
                                </div>
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Макс. давление в системе</span>
                                <div class="vjq-input-wrap">
                                    <input type="number" name="pressure_system_max" class="vjq-input"
                                           step="0.1" min="0">
                                    <span class="vjq-input-suffix">бар</span>
                                </div>
                            </label>
                        </div>

                        <label class="vjq-field vjq-field--full" style="margin-top:16px;">
                            <span class="vjq-field__label">Материал рабочего колеса / корпуса</span>
                            <input type="text" name="material" class="vjq-input"
                                   placeholder="Например: AISI 304 / чугун ASTM25B">
                        </label>
                    </section>

                    <!-- 3. Параметры жидкости -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Параметры перекачиваемой жидкости</h3>
                        <div class="vjq-grid vjq-grid--2">
                            <label class="vjq-field">
                                <span class="vjq-field__label">Название</span>
                                <input type="text" name="fluid_name" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Химическая формула</span>
                                <input type="text" name="fluid_formula" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Концентрация</span>
                                <input type="text" name="fluid_concentration" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Температура, °C</span>
                                <input type="text" name="fluid_temperature" class="vjq-input"
                                       placeholder="например: +5 … +30">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Вязкость</span>
                                <input type="text" name="fluid_viscosity" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Плотность</span>
                                <input type="text" name="fluid_density" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Концентрация механических примесей</span>
                                <input type="text" name="fluid_impurities_conc" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Размер механических примесей</span>
                                <input type="text" name="fluid_impurities_size" class="vjq-input">
                            </label>
                        </div>
                    </section>

                    <!-- 4. Двигатель -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Параметры двигателя</h3>
                        <div class="vjq-grid vjq-grid--2">
                            <label class="vjq-field">
                                <span class="vjq-field__label">Название</span>
                                <input type="text" name="motor_name" class="vjq-input">
                            </label>
                            <label class="vjq-field">
                                <span class="vjq-field__label">Напряжение</span>
                                <input type="text" name="motor_voltage" class="vjq-input"
                                       placeholder="например: 380 В">
                            </label>
                        </div>

                        <div class="vjq-field vjq-field--full" style="margin-top:18px;">
                            <span class="vjq-field__label">Работа с преобразователем частоты</span>
                            <div class="vjq-radio-group vjq-radio-group--inline">
                                <label class="vjq-radio">
                                    <input type="radio" name="vfd" value="builtin">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Да, встроенный (только для TPV)</span>
                                </label>
                                <label class="vjq-radio">
                                    <input type="radio" name="vfd" value="external">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Да, внешний</span>
                                </label>
                                <label class="vjq-radio">
                                    <input type="radio" name="vfd" value="no">
                                    <span class="vjq-radio__box"></span>
                                    <span class="vjq-radio__text">Нет</span>
                                </label>
                            </div>
                        </div>

                        <div class="vjq-field vjq-field--full" style="margin-top:14px;">
                            <label class="vjq-checkbox">
                                <input type="checkbox" name="explosion_proof" value="1">
                                <span class="vjq-checkbox__box"></span>
                                <span class="vjq-checkbox__text">Взрывозащищённое исполнение</span>
                            </label>
                        </div>
                    </section>

                    <!-- 5. Торцевое уплотнение -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Тип торцевого уплотнения</h3>
                        <div class="vjq-radio-group vjq-radio-group--inline">
                            <label class="vjq-radio">
                                <input type="radio" name="seal_type" value="single">
                                <span class="vjq-radio__box"></span>
                                <span class="vjq-radio__text">Одинарное</span>
                            </label>
                            <label class="vjq-radio">
                                <input type="radio" name="seal_type" value="double">
                                <span class="vjq-radio__box"></span>
                                <span class="vjq-radio__text">Двойное</span>
                            </label>
                            <label class="vjq-radio">
                                <input type="radio" name="seal_type" value="magnetic">
                                <span class="vjq-radio__box"></span>
                                <span class="vjq-radio__text">Магнитная муфта</span>
                            </label>
                        </div>
                        <p class="vjq-hint">
                            Для перекачивания взрывоопасных, легковоспламеняющихся, токсичных
                            и других опасных жидкостей может потребоваться герметичное исполнение
                            (с двойным торцевым уплотнением или магнитной муфтой).
                            За подробной информацией обращайтесь в компанию «Вандйорд Групп».
                        </p>
                    </section>

                    <!-- 6. Схема установки -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Схема установки насоса</h3>
                        <div class="vjq-schemes">

                            <!-- Above water -->
                            <label class="vjq-scheme">
                                <input type="radio" name="installation" value="above_water">
                                <div class="vjq-scheme__visual">
                                    <svg class="vjq-scheme__svg" viewBox="0 0 100 80" aria-hidden="true">
                                        <rect x="30" y="4" width="40" height="14" fill="#E8F4FD"
                                              stroke="#0093D0" stroke-width="1.2"/>
                                        <text x="50" y="14" font-size="7" text-anchor="middle"
                                              fill="#0093D0">P2</text>
                                        <line x1="50" y1="18" x2="50" y2="30" stroke="#0093D0" stroke-width="1.2"/>
                                        <circle cx="50" cy="37" r="7" fill="#fff" stroke="#0093D0" stroke-width="1.5"/>
                                        <polygon points="50,32 47,37 53,37" fill="#0093D0"/>
                                        <line x1="50" y1="44" x2="50" y2="62" stroke="#0093D0" stroke-width="1.2"/>
                                        <rect x="30" y="62" width="40" height="14" fill="#E8F4FD"
                                              stroke="#0093D0" stroke-width="1.2"/>
                                        <line x1="30" y1="68" x2="70" y2="68" stroke="#4FC3F7"
                                              stroke-width=".9" stroke-dasharray="2 1"/>
                                        <text x="50" y="74" font-size="7" text-anchor="middle"
                                              fill="#0093D0">P1</text>
                                    </svg>
                                </div>
                                <span class="vjq-scheme__label">Насос выше уровня воды</span>
                                <span class="vjq-scheme__check">✓</span>
                            </label>

                            <!-- Flooded -->
                            <label class="vjq-scheme">
                                <input type="radio" name="installation" value="flooded">
                                <div class="vjq-scheme__visual">
                                    <svg class="vjq-scheme__svg" viewBox="0 0 100 80" aria-hidden="true">
                                        <rect x="30" y="4" width="40" height="14" fill="#E8F4FD"
                                              stroke="#0093D0" stroke-width="1.2"/>
                                        <text x="50" y="14" font-size="7" text-anchor="middle"
                                              fill="#0093D0">P2</text>
                                        <line x1="50" y1="18" x2="50" y2="56" stroke="#0093D0" stroke-width="1.2"/>
                                        <rect x="22" y="50" width="56" height="26" fill="#E8F4FD"
                                              stroke="#0093D0" stroke-width="1.2"/>
                                        <line x1="22" y1="56" x2="78" y2="56" stroke="#4FC3F7"
                                              stroke-width=".9" stroke-dasharray="2 1"/>
                                        <circle cx="50" cy="63" r="6" fill="#fff" stroke="#0093D0" stroke-width="1.5"/>
                                        <polygon points="50,59 47,63 53,63" fill="#0093D0"/>
                                        <text x="50" y="75" font-size="7" text-anchor="middle"
                                              fill="#0093D0">P1</text>
                                    </svg>
                                </div>
                                <span class="vjq-scheme__label">Насос под заливом</span>
                                <span class="vjq-scheme__check">✓</span>
                            </label>

                            <!-- Semi-submersible -->
                            <label class="vjq-scheme">
                                <input type="radio" name="installation" value="semi_submersible">
                                <div class="vjq-scheme__visual">
                                    <svg class="vjq-scheme__svg" viewBox="0 0 100 80" aria-hidden="true">
                                        <rect x="30" y="4" width="40" height="14" fill="#E8F4FD"
                                              stroke="#0093D0" stroke-width="1.2"/>
                                        <text x="50" y="14" font-size="7" text-anchor="middle"
                                              fill="#0093D0">P2</text>
                                        <rect x="22" y="32" width="56" height="44" fill="#E8F4FD"
                                              stroke="#0093D0" stroke-width="1.2"/>
                                        <line x1="22" y1="42" x2="78" y2="42" stroke="#4FC3F7"
                                              stroke-width=".9" stroke-dasharray="2 1"/>
                                        <circle cx="50" cy="60" r="6" fill="#fff" stroke="#0093D0" stroke-width="1.5"/>
                                        <polygon points="50,56 47,60 53,60" fill="#0093D0"/>
                                        <line x1="50" y1="54" x2="50" y2="32" stroke="#0093D0" stroke-width="1.2"/>
                                        <text x="50" y="75" font-size="7" text-anchor="middle"
                                              fill="#0093D0">P1</text>
                                    </svg>
                                </div>
                                <span class="vjq-scheme__label">Насос полупогружной</span>
                                <span class="vjq-scheme__check">✓</span>
                            </label>

                        </div>
                    </section>

                    <!-- 7. Дополнительно -->
                    <section class="vjq-section">
                        <h3 class="vjq-section__title">Дополнительная информация</h3>
                        <label class="vjq-field vjq-field--full">
                            <span class="vjq-field__label">Дополнительные требования и комментарии</span>
                            <textarea name="additional_info" class="vjq-input vjq-textarea"
                                      rows="4"></textarea>
                        </label>
                        <div class="vjq-grid vjq-grid--2" style="margin-top:16px;">
                            <label class="vjq-field">
                                <span class="vjq-field__label">Дата заполнения</span>
                                <input type="date" name="fill_date" class="vjq-input"
                                       value="<?= date('Y-m-d') ?>">
                            </label>
                        </div>
                    </section>

                </form>
            </div>

            <!-- ============ SUCCESS VIEW ============ -->
            <div class="vjq-success" id="vjqSuccess" hidden>
                <div class="vjq-success__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
                <h3 class="vjq-success__title">Заявка успешно отправлена</h3>
                <p class="vjq-success__text">
                    Специалисты Grossen Group свяжутся с вами в течение рабочего дня.
                    При необходимости вы можете сохранить копию заполненных данных.
                </p>
                <div class="vjq-success__actions">
                    <button type="button" class="vjq-btn vjq-btn--outline" id="vjqDownloadJson">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Скачать JSON
                    </button>
                    <button type="button" class="vjq-btn vjq-btn--outline" id="vjqReset">
                        Заполнить ещё раз
                    </button>
                    <button type="button" class="vjq-btn vjq-btn--primary" data-vjq-close>
                        Закрыть
                    </button>
                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <footer class="vjq-footer">
            <div class="vjq-footer__left">
                <a href="<?= $vjq_pdf_path ?>"
                   class="vjq-btn vjq-btn--ghost"
                   download>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Скачать бланк PDF
                </a>
            </div>
            <div class="vjq-footer__right">
                <button type="button" class="vjq-btn vjq-btn--outline" data-vjq-close>
                    Отмена
                </button>
                <button type="submit" form="vjqForm" class="vjq-btn vjq-btn--primary" id="vjqSubmit">
                    Отправить заявку
                </button>
            </div>
        </footer>

    </div>
</div>