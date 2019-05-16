<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BProductDump extends ProductDump
{
  use BackendActiveRecordTrait;

  static private $list;

  public static function listData($key = 'id', $value = 'name', CDbCriteria $criteria = null)
  {
    $index = serialize(array($key, $value, $criteria) );

    if( isset(self::$list[$index]) )
      return self::$list[$index];

    $value = function($model) {
      /**
       * @var BProductDump $model
       */
      return $model->name.' '.$model->description;
    };

    self::$list[$index] = parent::listData($key, $value, $criteria);

    ksort(self::$list[$index]);

    return self::$list[$index];
  }
}