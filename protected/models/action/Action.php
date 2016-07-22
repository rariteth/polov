<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static Action model($class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property string $name
 * @property string $url
 * @property string $notice
 * @property string $content
 * @property string $timer_until
 * @property boolean $visible
 *
 * @property ProductPartition $partition
 * @property FSingleImage $image
 * @property ActionPeriod[] periods
 *
 * @method Action active() scope
 * @method Action last() scope
 * @mixin AssociationBehavior
 *
 */
class Action extends FActiveRecord
{
  const PRODUCTS_LIMIT = 15;

  /**
   * @var FActiveDataProvider
   */
  protected $dataProvider;

  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'images'),
      'associationBehavior' => array('class' => 'AssociationBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, 'ActionPeriod', 'action_id'),
      'partition' => array(self::BELONGS_TO, 'ProductPartition', 'partition_id'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => $alias.'.position',
      'with' => 'periods',
      'together' => true,
    );
  }

  public function scopes()
  {
    return array(
      'active' => array(
        'condition' => 'NOW() > periods.date_from AND NOW() < periods.date_to',
      ),
      'last' => array(
        'order' => 't.id DESC',
        'limit' => 2,
        'condition' => 't.id != '.$this->getPrimaryKey(),
      )
    );
  }

  /**
   * @param $partitionId
   *
   * @return $this
   */
  public function partition($partitionId)
  {
    $this->getDbCriteria()->compare('partition_id', $partitionId);
    return $this;
  }

  /**
   * @param int $limit
   *
   * @return FActiveDataProvider
   */
  public function getDataProvider($limit)
  {
    if( !isset($this->dataProvider) )
    {
      $productList = new ProductList($this->getActionCriteria($limit), null, false, null);
      $this->dataProvider = $productList->getDataProvider();
    }

    return $this->dataProvider;
  }

  public function getActionCriteria($limit)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('t.dump', '>'.ProductDump::NOT_AVAILABLE);

    if( isset($limit) )
      $criteria->limit = $limit;

    return $this->getAssociationForMe('Product')->getAssociationCriteria($criteria);
  }

  /**
   * @return DateInterval
   */
  public function getTimerInterval()
  {
    $date = new DateTime($this->timer_until, new DateTimeZone("Europe/Moscow"));
    $now = new DateTime('now');

    return $date > $now ? $date->diff($now) : null;
  }
}