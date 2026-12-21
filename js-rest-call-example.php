<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

use Bitrix\Main\UI\Extension;

global $APPLICATION;
$APPLICATION->SetTitle('Добавление книги');

Extension::load([
    'restclient',
    'ui.forms',
    'ui.buttons',
    'ui.alerts',
    'date',
]);
?>

<div class="book-form-wrapper" style="max-width: 550px; padding: 24px; background: #fff; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <div id="BOOK_FORM_ALERT" style="margin-bottom: 15px;"></div>

    <form id="BOOK_ADD_FORM" class="ui-form" novalidate>
        <!-- Название книги -->
        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text">Название книги *</div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                    <input type="text" name="title" class="ui-ctl-element" placeholder="Например: Чистый код" required>
                </div>
            </div>
        </div>

        <!-- Авторы -->
        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text">Авторы *</div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                    <input type="text" name="authors" class="ui-ctl-element" placeholder="Иван Иванов, Петр Петров" required>
                </div>
                <div style="font-size: 12px; color: #828b95; margin-top: 4px;">
                    Укажите одного или нескольких авторов строго через запятую (без точки с запятой и лишних пробелов по краям)
                </div>
            </div>
        </div>

        <div class="ui-form-row" style="display: flex; gap: 15px;">
            <div style="flex: 1;">
                <div class="ui-form-label">
                    <div class="ui-ctl-label-text">Количество страниц</div>
                </div>
                <div class="ui-form-content">
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input type="number" name="pages" class="ui-ctl-element" min="1" step="1" placeholder="464">
                    </div>
                </div>
            </div>

            <div style="flex: 1;">
                <div class="ui-form-label">
                    <div class="ui-ctl-label-text">Год издания</div>
                </div>
                <div class="ui-form-content">
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input type="number" name="year" class="ui-ctl-element" min="1000" max="2100" step="1" placeholder="2024">
                    </div>
                </div>
            </div>
        </div>

        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text">Дата публикации</div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-after-icon ui-ctl-datetime ui-ctl-w100">
                    <div class="ui-ctl-after ui-ctl-icon-calendar"></div>
                    <input type="text" name="publication_date" class="ui-ctl-element" placeholder="ДД.ММ.ГГГГ" onclick="BX.calendar({node: this, field: this, bTime: false});">
                </div>
            </div>
        </div>

        <div class="ui-form-row" style="margin-top: 24px;">
            <button type="submit" id="BOOK_SUBMIT_BTN" class="ui-btn ui-btn-primary">
                Добавить книгу
            </button>
        </div>
    </form>
</div>

<script>
    BX.ready(function() {
        const form = document.getElementById('BOOK_ADD_FORM');
        const submitBtn = document.getElementById('BOOK_SUBMIT_BTN');
        const alertContainer = document.getElementById('BOOK_FORM_ALERT');

        function showAlert(text, typeClass) {
            alertContainer.innerHTML = '';
            const alert = new BX.UI.Alert({
                text: text,
                color: typeClass,
                closeBtn: true,
                animated: true
            });
            alert.renderTo(alertContainer);
        }

        function validateAuthors(value) {
            if (!value) return false;

            const strictCommaRegex = /^[^,;/|]+(?:\s*,\s*[^,;/|]+)*$/;
            return strictCommaRegex.test(value);
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            alertContainer.innerHTML = '';

            const title = form.querySelector('input[name="title"]').value.trim();
            const authorsRaw = form.querySelector('input[name="authors"]').value.trim();
            const pagesVal = form.querySelector('input[name="pages"]').value.trim();
            const yearVal = form.querySelector('input[name="year"]').value.trim();
            const pubDateVal = form.querySelector('input[name="publication_date"]').value.trim();

            if (!title) {
                showAlert('Пожалуйста, укажите название книги.', BX.UI.Alert.Color.WARNING);
                return;
            }

            if (!validateAuthors(authorsRaw)) {
                showAlert(
                    'Некорректный формат авторов. Перечислите их строго через запятую без пустых элементов и других разделителей (например: <i>Иван Иванов, Петр Петров</i>).',
                    BX.UI.Alert.Color.WARNING
                );
                return;
            }

            if (pagesVal !== '' && (!Number.isInteger(Number(pagesVal)) || Number(pagesVal) <= 0)) {
                showAlert('Количество страниц должно быть положительным целым числом.', BX.UI.Alert.Color.WARNING);
                return;
            }

            if (yearVal !== '' && (!/^\d{4}$/.test(yearVal))) {
                showAlert('Год издания должен состоять из 4 цифр.', BX.UI.Alert.Color.WARNING);
                return;
            }


            const authorsNormalized = authorsRaw.split(',').map(item => item.trim()).join(', ');

            const bookPayload = {
                'TITLE': title,
                'AUTHORS': authorsNormalized,
            };

            if (pagesVal !== '') bookPayload['PAGES'] = parseInt(pagesVal, 10);
            if (yearVal !== '') bookPayload['YEAR'] = parseInt(yearVal, 10);
            if (pubDateVal !== '') bookPayload['PUBLICATION_DATE'] = pubDateVal;

            submitBtn.classList.add('ui-btn-wait');
            submitBtn.disabled = true;

            BX.rest.callMethod(
                'otus.book.add', {
                    'BOOK': bookPayload
                },
                function(result) {
                    submitBtn.classList.remove('ui-btn-wait');
                    submitBtn.disabled = false;

                    if (result.error()) {
                        const err = result.error();
                        showAlert('Ошибка: ' + (err.ex?.error_description || err.error), BX.UI.Alert.Color.DANGER);
                        console.error(err);
                    } else {
                        const newId = result.data();
                        showAlert('Книга успешно добавлена! ID: <b>' + newId + '</b>', BX.UI.Alert.Color.SUCCESS);
                        form.reset();
                    }
                }
            );
        });
    });
</script>

<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
