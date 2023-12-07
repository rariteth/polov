<?php

namespace argilla\catalog\yml\activeRecord;


use CActiveRecord;


/**
 * Class ImageActiveRecord
 * @package argilla\catalog\yml\models
 *
 * @property int $id
 * @property int $parent
 * @property string $name
 * @property string $notice
 * @property int $position
 * @property string $type
 */
class Image extends CActiveRecord
{

  // ------------------------------
  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }
  
  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return array(
      'order' => $alias.".xml desc, ".$alias.".type = 'main' desc, IF(".$alias.".position = 0, 1, 0), ".$alias.".position",
    );
  }
  
  public function tableName(): string
  {
    return '{{product_img}}';
  }
}
