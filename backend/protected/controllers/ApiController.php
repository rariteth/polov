<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ApiController extends BController
{
  protected $tokenList = [
    'spritiv-894lNasjc39023j4rlJal94f7asl6jMXDqwa3Ddfo09u'
  ];

  public function beforeAction($action)
  {
    return true;
  }

  public function actionRefreshFilter()
  {
    try
    {
      Yii::app()->params['apiMode'] = true;
      $this->checkAuth();
      $this->forward('/filter/filter/refreshAll', false);
      echo 'success';
    }
    catch(Exception $e)
    {
      echo 'Ошибка. '.$e->getMessage();
    }
  }

  private function checkAuth()
  {
    if( !($token = Yii::app()->request->getParam('token')) )
      throw new RuntimeException('Не указан токен');

    if( !in_array($token, $this->tokenList) )
      throw new RuntimeException('Не верный токен');
  }
}