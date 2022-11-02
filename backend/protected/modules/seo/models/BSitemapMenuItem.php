<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

class BSitemapMenuItem extends BActiveRecord
{
  public function rules()
  {
    return [
      ['parent', 'required'],
      ['name, url', 'length', 'max' => 255],
      ['position, visible', 'numerical', 'integerOnly' => true]
    ];
  }
  
  public function defaultScope()
  {
    return [
      'order' => 'IF(position=0, 1, 0), position ASC'
    ];
  }
}