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
 * @property string $contact
 * @property string $content
 */
class Contacts extends FActiveRecord
{
  public function rules()
  {
    return array(
      array('contact', 'required'),
      array('name', 'length', 'max' => 255),
      array('content', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return array(
      'name'    => 'Имя',
      'contact'   => 'Телефон или email',
      'content' => 'Текст сообщения'
    );
  }
}