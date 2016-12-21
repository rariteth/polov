<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SActiveRecord');
/**
 * Class FilterModel
 *
 * @property integer $id
 * @property string $description
 * @property string $source
 * @property string $source_id
 * @property string $destination
 * @property string $query
 * @property integer $exclude
 */
class FilterModel extends SActiveRecord
{
  public function tableName()
  {
    return '{{filter}}';
  }

  /**
   * @return array
   */
  public function getFilterAttributes()
  {
    parse_str($this->query, $attributes);

    return Arr::get($attributes, $this->destination, []);
  }

  public function afterDelete()
  {
    parent::afterDelete();

    $filterManager = new BFilterManager();
    $filterManager->clearAssociationByFilterModel($this);
  }
}