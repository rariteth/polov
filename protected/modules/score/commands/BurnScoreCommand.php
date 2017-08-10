<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\modules\score\components\ScoreManager;

Yii::import('frontend.share.SNotification');
Yii::import('frontend.share.SmsSender');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.commands.components.LoggingCommand');
Yii::import('frontend.commands.components.LoggingCommand');

class BurnScoreCommand extends LoggingCommand
{
  private $daoUser;

  public function __construct($name, $runner)
  {
    parent::__construct($name, $runner);

    $this->daoUser = new DaoUser();
  }

  public function actionBurn()
  {
    Utils::longLife(30);

    try
    {
      $list = $this->getUserProfileList(new DateTime(), '<=');
      $scoreManager = new ScoreManager();
      foreach($list as $userProfile)
      {
        $scoreManager->burnOffScore($userProfile['user_id']);
      }
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  /**
   * @param $periodBeforeBurnOff - days
   */
  public function actionSendNotification($periodBeforeBurnOff)
  {
    $periodBeforeBurnOff = intval($periodBeforeBurnOff);

    Utils::longLife(120);

    try
    {
      $date = new DateTime();
      $date->add(new DateInterval('P'.$periodBeforeBurnOff.'D'));
      $list = $this->getUserProfileList($date, '=');
      $userList = $this->daoUser->getUsersByAttributes(['id' => array_keys($list)], false, 'id');

      foreach($list as $userProfile)
      {
        if( $userProfile['not_send_notification'] )
          continue;

        $email = Arr::get($userList, $userProfile['user_id'], ['email' => ''])['email'];
        $unsubcsribeUrl = 'user/unsubscribe/'.$userProfile['unsubscribe_notification_hash'];
        $this->sendNotification($userProfile['name'], $userProfile['phone'], $email, $userProfile['score'], $periodBeforeBurnOff, $unsubcsribeUrl, $userProfile['user_id']);
      }
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }
  }

  protected function sendNotification($name, $phone, $email, $score, $days, $unsubcsribeUrl, $userId)
  {
    $dayText = Utils::plural(intval($days), 'день,дня,дней');
    $scoreText = Utils::plural(intval($score), 'балл,балла,баллов');
    $burnDate = (new DateTime)->add(new DateInterval('P'.$days.'D'));

    if( $email )
    {
      /*      Yii::import('frontend.extensions.YiiMailer.YiiMailer');
            $mail = new YiiMailer();
            $mail->setLayout('main');
            $mail->setView('burnOffBonus');
            $mail->setFrom('from@example.com', 'Argilla');
            $mail->setTo('tatarinov@shogo.ru');
            $mail->setSubject('Mail subject');
            $mail->setData(['host' => 'http://kupimvamvino.ru', 'name' => $name, 'score' => $score, 'days' => $days, 'dayText' => $dayText, 'scoreText' => $scoreText]);
            $mail->send();*/

      Yii::app()->notification->send('BurnOffScore', [
        'name' => $name,
        'score' => $score,
        'days' => $days,
        'dayText' => $dayText,
        'scoreText' => $scoreText,
        'burnDate' => $burnDate->format('d/m/Y'),
        'unsubscribeUrl' => $unsubcsribeUrl,
        'userId' => $userId
      ], $email);

      return;
    }
    else if( $phone )
    {
      $smsSender = new SmsSender();
      $message = 'Через '.$days.' '.$dayText.' у вас '.Utils::plural($score, 'сгорит,сгорят,сгорят').' '.$score.' '.$scoreText.'. https://kupimvamvino.ru';
      $smsSender->send(ViewHelper::getClearPhone($phone, '7'), $message);
    }
  }

  protected function getUserProfileList(DateTime $dataTime, $condition)
  {
    $criteria = new CDbCriteria();
    $criteria->condition = "date_burn_score ".$condition." '".$dataTime->format('Y-m-d')."' AND (date_burn_score IS NOT NULL) AND score > 0 ";

    return Arr::indexBy($this->daoUser->getUserProfileListByCriteria($criteria), 'user_id');
  }
}