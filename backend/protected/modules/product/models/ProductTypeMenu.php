<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class ProductTypeMenu
 *
 * @property integer $id
 * @property integer $type_id
 * @property string $name
 * @property string $url
 * @property integer $position
 */
class ProductTypeMenu extends SActiveRecord
{
  public function rules()
  {
    return [
      ['url, name', 'required'],
      ['position, type_id', 'numerical', 'integerOnly' => true],
      ['url, name', 'length', 'max' => 255],
    ];
  }
}