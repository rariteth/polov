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

  public function actionForm()
  {
    $this->contactsForm->ajaxValidation();

    if ($this->contactsForm->save())
    {
      $this->contactsForm->sendNotificationBackend();

      $formMessage = $this->textBlockRegister(
        'Форма Напишите нам - Заявка принята',
        '<div class="m7">Ваша заявка принята.</div>',
        null
      );

      $this->contactsForm->responseSuccess($formMessage);
    }
  }
}