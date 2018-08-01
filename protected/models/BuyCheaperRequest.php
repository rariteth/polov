<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models
 *
 * @property integer $id
 * @property string $phone
 * @property string $content
 * @property string $articul
 */
class BuyCheaperRequest extends FActiveRecord
{
  public function rules()
  {
    return array(
      array('phone', 'required'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('articul', 'length', 'max' => 255),
      array('content', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return array(
      //'name'    => 'Имя',
      'phone'   => 'Телефон',
      'articul'   => 'Название товара',
      //'email'    => 'E-mail',
      'content' => 'Комментарий',
    );
  }
}