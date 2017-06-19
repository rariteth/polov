<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 *
 */
class LandingController extends FController
{
  public $layout = 'landing';

  public function actionIndex()
  {
    $this->render('index');
  }

  public function getMainUrl()
  {
    switch(Yii::app()->request->getQuery('utm_source'))
    {
      case 'direct_vine':
        $urmSource = 'landinglogodirect';
      break;

      case 'adwords_vine':
        $urmSource = 'landinglogogoogle';
      break;

      default:
        $urmSource = 'landinglogo';
    }

    return $this->createUrl('index/index', [
      'utm_source' => $urmSource
    ]);
  }
}