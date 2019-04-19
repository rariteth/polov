<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SActiveRecord');
/**
 * @property integer $id
 * @property string $name
 * @property string $description
 */
class ProductDump extends SActiveRecord
{
  const AVAILABLE = 10; //В наличии

  const AVAILABLE_STORAGE = 9; //На складе

  const AVAILABLE_ORDER = 8; //Предзаказ

  const NOT_AVAILABLE = 0; //Нет в наличии

  /**
   * @var ProductDump[]
   */
  private static $list;

  /**
   * @return ProductDump[]
   */
  private static function getList()
  {
    if( is_null(self::$list) )
      self::$list = Arr::indexBy(self::model()->findAll(), 'id');

    return self::$list;
  }

  /**
   * @param integer $id
   *
   * @return string
   */
  public static function getName($id)
  {
    $list = self::getList();

    return $list[$id]->name;
  }

  /**
   * @param integer $id
   *
   * @return string
   */
  public static function getDescription($id)
  {
    $list = self::getList();

    return $list[$id]->description;
  }
}