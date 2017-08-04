<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property integer $id
 * @property string $name
 * @property string $handler
 * @property integer $status
 * @property string $created
 * @property string $updated
 * @property string $log
 * @property string $params
 *
 * @property BCommandFileBehavior $file
 *
 * @method BCommand model() static
 */
class BCommand extends BActiveRecord
{
  const STATUS_READY = 1;

  const STATUS_PROCESS = 2;

  const STATUS_SUCCESS = 3;

  const STATUS_ERROR = 4;

  /** @var  BCommandProperty */
  public $parameters;

  /** @var  CUploadedFile */
  public $uploader;

  public static function statuses()
  {
    return [
      static::STATUS_READY => 'Ожидает',
      static::STATUS_PROCESS => 'Выполняется',
      static::STATUS_SUCCESS => 'Выполнено',
      static::STATUS_ERROR => 'Ошибка',
    ];
  }

  public static function handlers()
  {
    return array_merge(static::exportHandlers(), static::importHandlers(), [
    ]);
  }

  public static function exportHandlers()
  {
    return [
      'BCommandHandlerExportProduct' => 'Экспорт товаров',
      'BCommandHandlerExportABC' => 'Экспорт ABC',
    ];
  }

  public static function importHandlers()
  {
    return [
      'BCommandHandlerImportABC' => 'Импорт ABC',
    ];
  }

  public function init()
  {
    parent::init();
    $this->parameters = new BCommandProperty();
  }

  public function isReady()
  {
    return $this->status == static::STATUS_READY;
  }

  public function isProcess()
  {
    return $this->status == static::STATUS_PROCESS;
  }

  public function isSuccess()
  {
    return $this->status == static::STATUS_SUCCESS;
  }

  public function isError()
  {
    return $this->status == static::STATUS_ERROR;
  }

  public function isImportCommand()
  {
    return array_key_exists($this->handler, static::importHandlers());
  }

  public function isExportCommand()
  {
    return array_key_exists($this->handler, static::exportHandlers());
  }

  public function getStatusName()
  {
    return isset(static::statuses()[$this->status]) ? static::statuses()[$this->status] : null;
  }

  public function behaviors()
  {
    return [
      'CTimestampBehavior' => [
        'class' => 'zii.behaviors.CTimestampBehavior',
        'createAttribute' => 'created',
        'updateAttribute' => 'updated',
      ],
      'file' => [
        'class' => 'BCommandFileBehavior',
        'root' => realpath(Yii::getPathOfAlias('frontend') . '/../'),
        'dir' => '/f/upload/csv/',
      ],
    ];
  }
  public function rules()
  {
    return [
      ['name, handler', 'required'],
      ['handler', 'in', 'range' => array_keys(static::handlers())],
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'name' => 'Название',
      'handler' => 'Обработчик',
      'status' => 'Статус',
      'statusName' => 'Статус',
      'date' => 'Дата',
      'created' => 'Создано',
      'updated' => 'Последнее обновление',
    ]);
  }

  public function tableName()
  {
    return '{{command}}';
  }

  public function run()
  {
    try  {
      return call_user_func_array([$this->handler, 'handle'], [$this]);
    } catch (Exception $e) {
      $this->status = static::STATUS_ERROR;
      $this->save(false);
    }
    return false;
  }

  protected function beforeValidate()
  {
    $this->uploader = CUploadedFile::getInstance($this, 'file.filename');
    return parent::beforeValidate();
  }


  protected function beforeSave()
  {
    $this->params = json_encode($this->parameters);
    return parent::beforeSave();
  }

  protected function afterFind()
  {
    parent::afterFind();
    $this->parameters = json_decode($this->params, true);
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->order = 'created DESC';
    return $criteria;
  }
}