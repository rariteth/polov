<?php


/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductSyncCsv model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property string $date
 * @property string $file
 * @property integer $status
 * @property string $status_comment
 * @property integer $total_items
 * @property integer $process_item
 * @property string $last_update_time
 * @property integer $used_memory
 */
class BProductSyncCsv extends BActiveRecord
{
  const STATUS_READY = 1;

  const STATUS_PROCESS = 2;

  const STATUS_SUCCESS = 3;

  const STATUS_ERROR = 4;

  public static function statusList()
  {
    return [
      self::STATUS_READY => 'Ожидает',
      self::STATUS_PROCESS => 'Обрабатывается',
      self::STATUS_SUCCESS => 'Завершено',
      self::STATUS_ERROR => 'Ошибка',
    ];
  }

  public function getStatusName()
  {
    return self::statusList()[$this->status];
  }

  public function defaultScope()
  {
    return array(
      'order' => 'id DESC'
    );
  }

  public function behaviors()
  {
    return array(
      'uploadBehavior' => array(
        'class' => 'UploadBehavior',
        'validAttributes' => 'file'
      ),
    );
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
      array('status, total_items, process_item', 'numerical', 'integerOnly' => true),
      array('name, status, status_comment, used_memory', 'length', 'max' => 255),
      array('last_update_time', 'safe'),
      array('id, name, date, file, status', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'file' => 'Файл',
      'statusName' => 'Статус',
    ));
  }

  public function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('file', $this->file, true);
    $criteria->compare('date', $this->date, true);
    $criteria->compare('status', $this->status);

    return $criteria;
  }

  public function isReady()
  {
    return !empty($this->file) && $this->status == self::STATUS_READY;
  }

  public function isCompleted()
  {
    return in_array($this->status, [self::STATUS_SUCCESS, self::STATUS_ERROR]);
  }

  public function getMessagesDataProvider()
  {
    $criteria = new CDbCriteria;
    $criteria->compare('sync_id', $this->id);

    return new BActiveDataProvider('BProductSyncCsvMessage', array(
      'criteria' => $criteria,
      'sort' => array(
        'defaultOrder' => 'id',
      )
    ));
  }
}