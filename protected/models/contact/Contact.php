<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.contact
 */
Yii::import('frontend.share.components.SActiveRecord');
/**
 * Class Contact
 *
 * @property integer $id
 * @property integer $parent
 * @property integer $position
 * @property string $name
 * @property string $sysname
 * @property string $url
 * @property string $address
 * @property string $work_time
 * @property string $coordinates
 * @property string $notice
 * @property string $img
 * @property string $img_big
 * @property string $map
 * @property string $mobile_map
 * @property integer $visible
 *
 * @property ContactGroup[] $groups
 * @property ContactTextBlock[] $blocks
 *
 * @mixin ActiveImageBehavior
 */
class Contact extends SActiveRecord implements JsonSerializable
{
  public $image;

  public $imageBig;

  private $groups;

  private $children;

  public function behaviors()
  {
    return array(
      'imagesBehavior' => array('class' => 'frontend.models.behaviors.ActiveImageBehavior', 'imageClass' => 'ContactImage'),
    );
  }

  public function relations()
  {
    return array(
      'blocks' => array(self::HAS_MANY, 'ContactTextBlock', 'contact_id', 'order' => 'b.position ASC', 'alias' => 'b'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => "IF({$alias}.position=0, 99999, {$alias}.position)"
    );
  }

  /**
   * @param $groupName
   *
   * @return ContactField[]
   */
  public function getFields($groupName)
  {
    if( $this->groups === null )
      $this->groups = ContactGroup::model()->findAllByAttributes(array('contact_id' => $this->id));

    foreach($this->groups as $group)
      if( $group->sysname === $groupName )
        return $group->fields;

    return [];
  }

  /**
   * @param $groupName
   *
   * @return ContactField
   */
  public function getField($groupName)
  {
    return Arr::reset($this->getFields($groupName));
  }

  /**
   * @param $sysname
   *
   * @return ContactTextBlock[]
   */
  public function getBlocksBySysname($sysname)
  {
    $blocks = array_filter($this->blocks, function(ContactTextBlock $block) use ($sysname) {
      return $block->sysname === $sysname;
    });

    uasort($blocks, SortingHelper::sortByPosition());

    return $blocks;
  }

  /**
   * @param $sysname
   *
   * @return ContactTextBlock|null
   */
  public function getBlockBySysname($sysname)
  {
    return Arr::reset($this->getBlocksBySysname($sysname));
  }

  /**
   * @return Contact[]
   */
  public function getChildren()
  {
    if( is_null($this->children) )
    {
      $model = new Contact();
      $this->children = $model->findAllByAttributes(['parent' => $this->id]);
    }

    return $this->children;
  }

  public function getJsonMarker()
  {
    return json_encode([$this->markersData($this)]);
  }

  public function getJsonMarkers()
  {
    $dataShops = [];

    foreach($this->getChildren() as $shop)
    {
      $dataShops[] = $this->markersData($shop);
    }

    return json_encode($dataShops);
  }

  protected function afterFind()
  {
    if( !empty($this->img) )
      $this->image = new FSingleImage($this->img, 'contact');

    if( !empty($this->img_big) )
      $this->imageBig = new FSingleImage($this->img_big, 'contact');

    parent::afterFind();
  }

  protected function markersData(Contact $shop)
  {
    return [
      'id' => $shop->id,
      'dealer_id' => $shop->id,
      'city_id' => 'city-'.$this->id,
      'href' => Yii::app()->createUrl('contact/shop', ['url' => $shop->url]),
      'url' => $shop->name,
      'email' => $shop->getField('emails'),
      'city' => $this->name,
      'address' => CHtml::tag('p', ['class' => 'address-icon'], $shop->address),
      'coordinates' => explode(',', $shop->coordinates),
      'phone' => implode('', array_map(function(ContactField $field) {return CHtml::tag('p', ['class' => 'phone-icon'], $field->value);}, $shop->getFields('phones'))),
      'dealer' => [
        'name' => $shop->name,
        'img' => ''
      ],
      'position' => '',
      'city_position' => ''
    ];
  }

  public function jsonSerialize()
  {
    return [
      'id' => $this->id,
      'name' => $this->name,
      'address' => $this->address,
      'coordinates' => explode(',', $this->coordinates),
    ];
  }


}