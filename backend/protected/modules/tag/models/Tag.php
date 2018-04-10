<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @property integer $id
 * @property string $name
 * @property string $header
 * @property string $url
 * @property string $group
 * @property string $small_filter
 */
class Tag extends CActiveRecord
{
  public function tableName()
  {
    return '{{tag}}';
  }

  public static function model($className = __CLASS__)
  {
    return parent::model(get_called_class());
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
    );
  }

  public function isSmallFilter()
  {
    return (int) $this->small_filter == 1;
  }
}