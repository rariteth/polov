<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class BProductVolume
 * @method static BProductVolume model(string $class = __CLASS__)
 * @property string $id
 * @property integer $position
 * @property string $name
 */
class BProductVolume extends BActiveRecord
{
  public function behaviors()
  {
    return [
      'facetAliasBehavior' => ['class' => 'FacetAliasBehavior', 'parameter' => 'volume_id'],
      'headerBehavior' => ['class' => 'HeaderBehavior']
    ];
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
      array('position', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 255),
      array('id, position, name', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'position' => 'Position',
      'name' => 'Name',
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('position', $this->position);
    $criteria->compare('name', $this->name, true);

    return $criteria;
  }
}