<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ScoreController extends FController
{
  public function filters()
  {
    return array('accessControl');
  }

  public function accessRules()
  {
    return array(
      array('deny',
        'users' => array('?'),
      ),
    );
  }

  public function actionIndex()
  {
    $this->breadcrumbs = array(
      'Личный кабинет',
      'История начисления бонусов',
    );

    $daoScore = new \argilla\modules\score\components\DaoScore();
    $criteria = new CDbCriteria();
    $criteria->compare('user_id', Yii::app()->user->getId());
    $criteria->order = 'date DESC';
    $score = $daoScore->getAllScoreRecordsByCriteria($criteria);

    $this->render('score.views.bonuses', ['score' => $score]);
  }

  public function getMenu()
  {
    $userProfile = new UserProfileController('UserProfileController');

    return $userProfile->getMenu();
  }
}