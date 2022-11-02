<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */


class BSitemapMenu extends BActiveRecord
{
  public function rules()
  {
    return [
      ['name', 'required'],
      ['url', 'unique'],
      ['name, url', 'length', 'max' => 255],
      ['visible', 'numerical', 'integerOnly' => true]
    ];
  }
  
  public function relations()
  {
    return [
      'sitemapMenuItem' => [self::HAS_MANY, 'BSitemapMenuItem', 'parent']
    ];
  }
  
  public function attributeLabels()
  {
    return [
      'items' => 'Меню',
      'url' => 'Ссылка',
      'name' => 'Название',
      'visible' => 'Видимость',
      'sitemapMenuItem' => 'Ссылки',
    ];
  }
}