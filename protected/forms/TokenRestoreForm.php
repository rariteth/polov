<?php
return array(
    'class' => 'form one-column-form auth-form',

    'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

    'elements' => array(

        'email' => array(
            'id' => 'popup-login',
            'type' => 'email',
            'label' => 'E-mail',
            'placeholder' => 'E-mail',
            'layout' => '<div class="form-row"><div class="form-field">{input}</div></div>'
        ),

    ),

    'buttons' => array(
        'submit' => array(
            'type' => 'htmlSubmit',
            'class' => 'submit-button',
            'layout' => '<div class="form-submit"></div>',
            'label' => 'Отправить'
        ),
    ),
);
