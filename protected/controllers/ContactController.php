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
    $contact = Contact::model()->findByAttributes(['sysname' => 'main']);
    $this->breadcrumbs = ['Контакты'];

    $this->render('index', [
      'contact' => $contact,
    ]);
  }

  public function actionShop($url)
  {
    /**
     * @var Contact $model
     */
    $model = Contact::model()->findByUrl($url);

    $this->breadcrumbs = [
      'Контакты' => $this->createUrl('contact/index'),
      $model->name
    ];

    $this->render('shop', array('model' => $model));
  }
}