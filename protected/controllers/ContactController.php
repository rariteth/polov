<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class ContactController extends FController
{
  public function actionIndex()
  {
    $models = Contact::model()->findAllByAttributes(array('sysname' => 'contacts'));

    $this->breadcrumbs = array('Контакты');

    $this->render('index', array('models' => $models));
  }

  public function actionShop()
  {
    $models = Contact::model()->findAllByAttributes(array('sysname' => 'contacts'));

    $this->breadcrumbs = array('Контакты');

    $this->render('shop', array('models' => $models));
  }
}