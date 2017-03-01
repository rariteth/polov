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
 * @property BCommandBehaviorFile $file
 * @method BCommand model() static
 */
class BCommand extends BActiveRecord
{
  const HANDLER_IMPORT_PRODUCT = 'BCommandHandlerImportProduct';

  const HANDLER_IMPORT_GIFT = 'BCommandHandlerImportGift';

  const HANDLER_IMPORT_PRODUCT_IMAGES = 'BCommandHandlerImportProductImages';

  const HANDLER_EXPORT_PRODUCT = 'BCommandHandlerExportProduct';

  const HANDLER_EXPORT_GIFT = 'BCommandHandlerExportGift';

  const HANDLER_EXPORT_BIKE_PARAMETERS = 'BCommandHandlerExportBikeParameters';

  const STATUS_READY = 1;

  const STATUS_PROCESS = 2;

  const STATUS_SUCCESS = 3;

  const STATUS_ERROR = 4;

  /** @var  BCommandProperty */
  public $parameters;

  public static function listStatus()
  {
    return [
      static::STATUS_READY => 'Ожидает',
      static::STATUS_PROCESS => 'Выполняется',
      static::STATUS_SUCCESS => 'Выполнено',
      static::STATUS_ERROR => 'Ошибка',
    ];
  }

  public static function listHandlers()
  {
    return [
      static::HANDLER_EXPORT_PRODUCT => 'Экспорт продуктов',
      static::HANDLER_EXPORT_GIFT => 'Экспорт подарков',
      static::HANDLER_IMPORT_PRODUCT => 'Импорт продуктов',
      static::HANDLER_IMPORT_PRODUCT_IMAGES => 'Импорт изображений продуктов',
      static::HANDLER_IMPORT_GIFT => 'Импорт подарков',
      static::HANDLER_EXPORT_BIKE_PARAMETERS => 'Экспорт велосипедов с параметрами',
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

  public function getStatusName()
  {
    return isset(static::listStatus()[$this->status]) ? static::listStatus()[$this->status] : null;
  }


  public function behaviors()
  {
    return [
      'file' => [
        'class' => 'BCommandBehaviorFile',
        'webDirectory' => '/f/upload/csv/',
        'directory' => '/f/upload/csv/'
      ],
    ];
  }


  public function rules()
  {
    return [
      ['name, handler', 'required'],
      ['handler', 'in', 'range' => array_keys(static::listHandlers())],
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

  protected function beforeValidate()
  {
    if(!parent::beforeValidate())
      return false;

    if($this->isNewRecord && in_array($this->handler, [static::HANDLER_IMPORT_PRODUCT, static::HANDLER_IMPORT_GIFT, static::HANDLER_IMPORT_PRODUCT_IMAGES])) {
      $source = $_FILES['BCommand']['tmp_name']['file'];
      if(!file_exists($source)) {
        $this->addError('handler', 'Не выбран загружаемый файл');
        return false;
      }
    }
    return true;
  }

  protected function beforeSave()
  {
    if(!parent::beforeSave())
      return false;

    $this->updated = date('Y-m-d H:i:s');

    if($this->isNewRecord && in_array($this->handler, [static::HANDLER_EXPORT_PRODUCT, static::HANDLER_EXPORT_GIFT, static::HANDLER_EXPORT_BIKE_PARAMETERS])) {
      $this->file->setFilename(date('YmdHis') . '_export.csv');
      $this->parameters['filename'] = $this->file->getFilename();
      $this->parameters['filepath'] = $this->file->getFilePath();
    }

    if($this->isNewRecord && in_array($this->handler, [static::HANDLER_IMPORT_PRODUCT, static::HANDLER_IMPORT_GIFT, static::HANDLER_IMPORT_PRODUCT_IMAGES])) {
      $source = $_FILES['BCommand']['tmp_name']['file'];
      $this->file->setFilename(date('YmdHis') . '_' . $_FILES['BCommand']['name']['file']);
      move_uploaded_file($source, $this->file->getFilePath());
      $this->parameters['filename'] = $this->file->getFilename();
      $this->parameters['filepath'] = $this->file->getFilePath();
    }

    $this->params = json_encode($this->parameters);
    return true;
  }

  protected function afterFind()
  {
    parent::afterFind();
    $this->parameters = json_decode($this->params, true);
    if(!empty($this->parameters['filename']))
    {
      $this->file->setFilename($this->parameters['filename']);
      $this->parameters['filepath'] = $this->file->getFilePath();
    }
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