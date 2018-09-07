<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 07.09.2018 11:34
 * @project oboima-gm
 */

return array(
    'class' => 'form ',

    'layout' => "{title}\n{errors}\n{elements}{description}\n<div class=\"form-submit\">{buttons}</div>\n",

    'elements' => array(

        'order_number' => array(
            'type' => 'text',
            'label' => 'Номер счёта',
            'readonly' => true,
        ),
        'amount' => array(
            'type' => 'text',
            'label' => 'К оплате',
            'placeholder' => 'К оплате',
        ),
        'client_name' => array(
            'type' => 'text',
            'label' => 'Покупатель',
            'placeholder' => 'Покупатель',
        ),
        'client_phone' => array(
            'type' => 'text',
            'label' => 'Ваш телефон',
            'placeholder' => 'Ваш телефон',
        ),
        'client_email' => array(
            'type' => 'text',
            'label' => 'Ваш E-mail',
            'placeholder' => 'Ваш E-mail',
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
