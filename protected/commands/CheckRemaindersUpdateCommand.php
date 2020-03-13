<?php

Yii::import('frontend.models.Settings');

class CheckRemaindersUpdateCommand extends CConsoleCommand
{
  public function actionIndex()
  {
    $this->checkRemainders();
  }

  private function checkRemainders()
  {
    try
    {
      $notUpdateDays = $this->getNotUpdateDays();
      $this->checkLastModify($notUpdateDays);
    }
    catch(Throwable $exception)
    {
      $subject = null;
      if( $exception->getCode() == 510 )
      {
        $message = 'Проверь, обновляются ли остатки. Судя по базе данных, '.$exception->getMessage();
        $subject = 'Не обновлялись остатки более '.$notUpdateDays.' дней';
      }
      else $message = $exception->getMessage();

      $this->sendNotification($message, $notUpdateDays);
    }
  }

  private function sendNotification($message, $nDays = null)
  {
    $notification = new SNotification();

    $notification->send('do_not_remainders_update', ['message' => $message, 'n' => $nDays], '', 'simple');
  }

  private function getNotUpdateDays(): int
  {
    $param = 'check_remainders_update_days';

    $settings = Settings::model()->findByAttributes(['param' => $param]);
    if( !$settings )
    {
      $settings = new Settings();
      $settings->param = $param;
      $settings->value = 1;
      $settings->notice = 'Уведомлять о не обновление остатков (дни)';
      $settings->save();
    }

    return $settings->value;

  }

  private function checkLastModify($notUpdateDays)
  {
    $dao = new DaoWarehouse();
    $criteria = new CDbCriteria();
    $criteria->select = 'MAX(last_updated) AS last_updated';
    $data = $dao->getRemaindersByCriteria($criteria);

    if( empty($data) )
       throw new RuntimeException('В remainders таблице нет записей');

    $item = reset($data)['last_updated'];

    if( empty($item) )
      throw new RuntimeException('В last_updated не задано');

    $lastDate = DateTime::createFromFormat('Y-m-d H:i:s', $item);
    $lastDate->setTime(0, 0, 0);
    $currentDate = new DateTime();
    $currentDate->setTime(0, 0, 0);

    $interval = $currentDate->diff($lastDate);

    $diffDays = $interval->days;

    if( $diffDays >= $notUpdateDays )
      throw new RuntimeException('более '.$diffDays.' дней не было обновления остатков', 510);
  }
}