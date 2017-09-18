<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('frontend.models.menu.IMenuItem');
/**
 * Class UrlMenuItem
 * @property integer $id
 * @property integer $parent
 * @property string $name
 * @property string $url
 * @property integer $visible
 */
class UrlMenuItem extends SActiveRecord implements IMenuItem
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

  public function getMenuUrl()
  {
    return $this->url;
  }

  public function getChildren()
  {
    return [];
  }

  public function getName()
  {
    return $this->name;
  }

  public function setDepth($depth = null)
  {

  }

  public function getSysname()
  {
    return '';
  }
}