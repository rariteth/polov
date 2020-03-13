<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class RequestProduct extends Order
{
  public function tableName()
  {
    return '{{order}}';
  }

  public function rules()
  {
    return [
      ['phone', 'required'],
      ['phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'],
      ['phone', 'length', 'min' => 18, 'max' => 18,
        'message' => 'Пожалуйста, введите правильный телефонный номер',
        'tooShort' => 'Пожалуйста, введите правильный телефонный номер',
        'tooLong' => 'Пожалуйста, введите правильный телефонный номер'
      ],
      ['email', 'email'],
      ['name, phone', 'length', 'min' => 3, 'max' => 255],
    ];
  }
}