<?php
mb_internal_encoding("UTF-8");
mb_http_output("UTF-8");

Yii::import('backend.modules.product.models.*');
Yii::import('backend.models.behaviors.*');
Yii::import('backend.components.*');
Yii::import('backend.components.db.*');
Yii::import('backend.components.interfaces.*');
Yii::import('frontend.extensions.upload.components.*');
Yii::import('frontend.share.*');
Yii::import('frontend.share.formatters.*');
Yii::import('frontend.share.validators.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.models.Settings');
Yii::import('frontend.components.ar.*');

class UpdateNoveltyStatusCommand extends CConsoleCommand
{
  public function actionIndex()
  {
    $daysLiveNoveltyData = Settings::model()->getValueToParam('count_day_novelty');
    
    if( !$daysLiveNoveltyData || (int)$daysLiveNoveltyData->value <= 0 )
    {
      $message = 'Количество дней жизни новинок не указанно.';
      $this->setLog($message);
      
      return;
    }
    
    $valueCount = (int)$daysLiveNoveltyData->value;
    
    $criteria = New CDbCriteria();
    $criteria->select = 'id';
    $criteria->compare('novelty', 1);
    $criteria->addCondition('TO_DAYS(NOW()) - TO_DAYS(ts_create) > '.$valueCount);
    
    $command = Yii::app()->db->schema->commandBuilder->createFindCommand('{{product}}', $criteria);
    $productIds = $command->queryColumn();
    
    if( !empty($productIds) )
    {
      $criteria = New CDbCriteria();
      $criteria->condition = "id in (".(implode(',', $productIds)).")";
      
      $command = Yii::app()->db->schema->commandBuilder->createUpdateCommand('{{product}}', ['novelty' => 0], $criteria);
      $result = $command->query();
    }
    $message = 'Проверка / обновление статусов новинок сроком больше '.$valueCount.' дней, обновлено '.count($productIds).' записей.';
    $this->setLog($message);
    echo $message.PHP_EOL;
  }
  
  protected function setLog($content = '', $file = null)
  {
    if( !$file )
      $file = __DIR__."/../../protected/runtime/novelty_update.log";
    
    error_log(date('d-m-Y H:i:s')." - ".$content."\r\n", 3, $file);
  }
  
}