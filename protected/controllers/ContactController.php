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
    $model = Contact::model()->findByAttributes(['sysname' => 'contacts']);
    $this->breadcrumbs = ['Контакты'];
    
    $this->render('index', ['model' => $model]);
  }
}