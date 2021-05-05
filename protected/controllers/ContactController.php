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
  public function behaviors()
  {
    return array_merge(parent::behaviors(), ['contactFormBehavior' => ['class' => ContactFormBehavior::class]]);
  }

  public function actionIndex()
  {
    $model = Contact::model()->findByAttributes(['sysname' => 'base']);
    $items = Contact::model()->findAllByAttributes(['parent' => $model->id]);
    $contactManager = ContactTextBlock::model()->getByKey('manager_contact');
    $this->breadcrumbs = ['Контакты'];

    $this->render('index', [
      'model' => $model,
      'items' => $items,
      'contactManager' => $contactManager,
    ]);
  }
}
