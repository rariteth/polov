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
}