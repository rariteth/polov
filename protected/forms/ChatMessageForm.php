<?php
return array(
    'class' => 'form chat--answer js-chat-form',

    'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

    'elements' => array(

        'text' => array(
            'type' => 'textarea',
            'label' => '',
            'placeholder' => 'Введите ваш ответ',
            'layout' => '<div class="form-field">{error}{input}</div>',
            'class' => 'chat--input',
            'rows' => 2,
        ),

        'predef' => array(
            'type' => 'dropdownlist',
            'label' => '',
            'placeholder' => '',
            'layout' => '<div class="form-field form-field_hint-padding">{error}{input}</div>',
            'class' => 'js-ready-answer',
            'items' => [],
            'prompt' => 'Выберите готовый ответ',
        ),

        'file' => array(
            'type' => 'file',
            'label' => '',
            'placeholder' => 'Выберите файл',
            'layout' => '
            <div class="form-field form-field_fileinput">
                {error}
                <label class="fileinput js-fileinput">
                    <div class="form-field form-field_fileinput">{input}</div>
                  Выберите файл
                </label>
            <div class="fileinput-filename js-fileinput-filename">Файл не выбран</div>
          </div>
            ',
        ),
    ),

    'buttons' => array(
        'submit' => array(
            'type' => 'htmlSubmit',
            'class' => 'submit-button',
            'label' => 'Отправить'
        ),
    ),
);
