<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BFacetVariant extends SActiveRecord
{
  use BackendActiveRecordTrait;

  public function tableName()
  {
    return '{{faceted_variant}}';
  }
}