<?php

namespace argilla\modules\remainder;

/**
 * Class RemainderConfig
 * @method static RemainderConfig getInstance()
 */
class RemainderConfig
{
  use \argilla\core\traits\Singleton;

  // Задает связь полей для для таблиц offer (например: id или sync_id) и remainder->offer_sync_id
  public $offerIdField;

  // Задает связь полей для для таблиц product (например: id или sync_id) и remainder->product_sync_id
  public $productIdField;

  // Использовать отпатки для торговых пердложений = true, если false то для продуктов
  public $remindersForOffers = true;

  /** @var \CDbConnection */
  private $dbConnection;

  public function getDbConnection()
  {
    if( is_null($this->dbConnection) )
    {
      $dns = 'mysql:host='.env('REMINDER_DB_HOST', env('DB_HOST')).';dbname='.env('REMINDER_DB_NAME', env('DB_NAME'));

      $this->dbConnection = \Yii::createComponent([
        'class' => 'system.db.CDbConnection',
        'connectionString' => $dns,
        'tablePrefix' => env('DB_PREFIX', 'argilla_'),
        'username' => env('REMINDER_DB_USER', env('DB_USER')),
        'password' => env('REMINDER_DB_PASS', env('DB_PASS')),
        'charset' => 'utf8',
        'schemaCachingDuration' => YII_DEBUG ? null : 3600,
        'enableProfiling' => YII_DEBUG,
        'enableParamLogging' => YII_DEBUG,
      ]);

      $this->dbConnection->active = true;
    }

    return $this->dbConnection;
  }

  protected function init()
  {
    $this->offerIdField = env('OFFER_ID_FIELD', 'id');
    $this->productIdField = env('PRODUCT_ID_FIELD', 'id');
    $this->remindersForOffers = boolval(env('REMINDER_FOR_OFFER', $this->remindersForOffers));
  }
}