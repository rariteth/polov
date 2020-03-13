<?php
class UserRegistrationBehavior extends SBehavior
{
  public function getRegistrationForm()
  {
    $registrationForm = new FForm('UserRegistration', new User());
    $registrationForm->loadFromSession = true;
    $registrationForm->clearAfterSubmit = true;
    $registrationForm->action = Yii::app()->createUrl('user/registration');
    $registrationForm['profile']->model = new UserProfile(User::SCENARIO_REGISTRATION);

    if( Yii::app()->request->isPostRequest )
      $registrationForm->model->email = CHtml::encode(Yii::app()->request->getParam('email', ''));

    $registrationForm->ajaxValidation();

    return $registrationForm;
  }
}