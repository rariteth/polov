<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.user.modules.userScore.models.*');

class ScoreHistoryWidget extends CWidget
{
  public $orderId;

  public function init()
  {
    if( empty($this->orderId) )
      throw new RequiredPropertiesException(__CLASS__, 'orderId');
  }

  public function run()
  {
/*    $daoScore = new \argilla\modules\score\components\DaoScore();
    $criteria = new CDbCriteria();
    $criteria->compare('event_data', $this->orderId);
    $criteria->order = 'date DESC';
    $scoreList = $daoScore->getAllScoreRecordsByCriteria($criteria);*/

    $data = BUserScore::model()->findAllByAttributes(['event_data' => $this->orderId]);

    $data = ['dataProvider' => new CArrayDataProvider($data)];
    Yii::app()->controller->renderPartial('backend.modules.user.modules.userScore.views.scoreHistory', $data);
  }
}