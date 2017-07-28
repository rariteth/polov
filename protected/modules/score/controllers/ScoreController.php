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
      'Мой профиль',
      'Приведи друга',
    );

    $scoreManager = new ScoreManager(Yii::app()->user->id);
    $this->render('score.views.score', array('scoreManager' => $scoreManager));
  }

  public function getMenu()
  {
    $userProfile = new UserProfileController('UserProfileController');

    return $userProfile->getMenu();
  }
}