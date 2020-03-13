<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

/**
 * Class BFacetVariant
 * @property string $parameter
 * @property string $variant
 * @property string $alias
 * @property int $position
 */
class BFacetVariant extends SActiveRecord
{
  use BackendActiveRecordTrait;

  public function tableName()
  {
    return '{{faceted_variant}}';
  }

  public function getPrimaryKey()
  {
    return implode('-',[$this->{'parameter'}, $this->{'variant'}]);
  }
}