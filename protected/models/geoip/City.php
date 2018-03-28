<?php
/**
 * User: tatarinov
 * Date: 17.11.12
 */
/**
 * Class City
 * @method static City model(string $class = __CLASS__)
 * @property string id
 * @property string name
 */
class City extends FActiveRecord
{
  const MOSCOW = 2097; //Москва

  public function tableName()
  {
    return '{{geoip_city}}';
  }

  public function defaultScope()
  {
    return array(
      'join' => 'JOIN {{geoip}} AS g ON g.id = t.id',
      'condition' => 'g.visible = 1',
      'order' => 'if(t.id = "'.self::MOSCOW.'", 0, 1), name'
    );
  }

  public function defaultCityScope()
  {
    //$this->specialSortScope();

    $this->getDbCriteria()->addCondition('g.show_default = :show_default');
    $this->getDbCriteria()->params = Arr::mergeAssoc($this->getDbCriteria()->params, [
      ':show_default' => 1
    ]);

    return $this;
  }

  public function specialSortScope()
  {
    $this->getDbCriteria()->order = 'IF(t.id = '.Yii::app()->location->id.', 0, 1), name';

    return $this;
  }
}
?>