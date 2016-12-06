<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductSyncCsvMessage model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $sync_id
 * @property string $text
 *
 * @property BProductSyncCsv $productSyncCsv
 */
class BProductSyncCsvMessage extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('sync_id, text', 'required'),
      array('sync_id', 'length', 'max' => 10),
      array('id, sync_id, text', 'safe', 'on' => 'search'),
    );
  }

  public function relations()
  {
    return array(
      'productSyncCsv' => array(self::BELONGS_TO, 'ProductSyncCsv', 'sync_id'),
    );
  }

  public function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('sync_id', $this->sync_id, true);
    $criteria->compare('text', $this->text, true);

    return $criteria;
  }
}