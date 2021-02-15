<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BUrlMenu extends UrlMenu
{
  use BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['pattern', 'required'],
      //['pattern', 'unique'],
      ['name, location', 'length', 'max' => 255],
      ['regular_expression, visible', 'numerical', 'integerOnly' => true]
    ];
  }

  public function attributeLabels()
  {
    return [
      'items' => 'Меню',
      'pattern' => 'url/регулярка',
      'name' => 'Название',
      'regular_expression' => 'Регулягное выражение',
      'visible' => 'Видимость',
      'location' => 'Расположение'
    ];
  }
}