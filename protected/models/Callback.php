<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models
 *
 * @property integer $id
 * @property string $name
 * @property string $phone
 * @property string $time
 * @property string $content
 */
class Callback extends SActiveRecord
{
  public function rules()
  {
    return array(
      array('phone', 'required'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('name', 'length', 'max' => 255),
      array('time, content', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return array(
      'name'    => 'Имя',
      'phone'   => 'Телефон',
      'time'    => 'Время звонка',
      'content' => 'Комментарий'
    );
  }
}