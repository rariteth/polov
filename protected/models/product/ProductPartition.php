<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static ProductPartition model(string $class = __CLASS__)
 *
 * @property string $id
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $img
 * @property string $notice
 * @property string $content
 * @property integer $visible
 */
class ProductPartition extends FActiveRecord
{
  const OBOI_ID = 1;

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'condition' => $alias.'.visible = 1',
    ];
  }

  /**
   * @return ProductSection[]
   */
  public function getSections()
  {
    $sectionIdList = CHtml::listData(ProductTreeAssignment::model()->findAllByAttributes(['dst' => 'partition', 'dst_id' => $this->id, 'src' => 'section']), 'src_id', 'src_id');

    return ProductSection::model()->findAllByPk($sectionIdList);
  }

  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    $route = 'product/partition';
    $data = array('partition' => $this->url);

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $data) : Yii::app()->createUrl($route, $data);
  }

    /**
     * Ищет Url раздела по id
     * Нужно для построителей url'ов разелов, коллекций и т.д. через urlFilter, которые идут на rout раздела
     * Быстрый запрос с кешированием в пределах хита
     *
     * @param $id
     * @return string
     */
  public static function findUrlById($id)
  {
      $id = (int) $id;
      if ($id <= 0)
          return '';

      static $urls = [];
      if (!isset($urls[$id]))
      {
          $criteria = new CDbCriteria();
          $criteria->limit = 1;
          $criteria->select = ['id', 'url'];
          $criteria->compare('id', $id);
          $model = self::model()->find($criteria);
          $urls[$id] = (string) Arr::getValue($model, 'url', '');
      }

      return $urls[$id];
  }
}