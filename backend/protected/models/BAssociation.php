<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>, Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.models
 *
 * @method static BAssociation model(string $class = __CLASS__)
 *
 * @property string $src
 * @property string $src_frontend
 * @property integer $src_id
 * @property string $dst
 * @property string $dst_frontend
 * @property integer $dst_id
 */
class BAssociation extends BActiveRecord implements AssociationInterface
{
  /**
   * @return string
   */
  public function tableName()
  {
    return '{{association}}';
  }

  public function relations()
  {
    return array(
      'product' => array(self::BELONGS_TO, 'BProduct', 'dst_id', 'on' => 'src = "BProductGroup" AND dst="BProduct"'),
    );
  }

  public function rules()
  {
    return array(
      array('position', 'numerical', 'integerOnly' => true)
    );
  }

  public function getChecked($parameters)
  {
    $criteria = new CDbCriteria();

    foreach($parameters as $key => $value)
      $criteria->compare($key, $value);

    return $this->count($criteria) ? true : false;
  }

  public function getAssociatedKeys($data = null)
  {
    if( !isset($data) )
    {
      $data = Arr::extract($_GET, array('src', 'dst', 'srcId'));
    }

    if( isset($data['srcId']) )
    {
      $data['src_id'] = Arr::get($data, 'srcId');
    }

    unset($data['srcId']);

    return CHtml::listData(self::model()->findAllByAttributes($data), 'dst_id', 'dst_id');
  }
}