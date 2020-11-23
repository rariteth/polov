<?php

namespace argilla\modules\subscribe\components;

use argilla\modules\subscribe\models\Subscribe;
use CHtml;
use Yii;
use CWidget;

class SubscribeWidget extends CWidget
{
  public $formHtmlOptions = [];

  public $buttonHtmlOptions = [];

  public $buttonText = '';

  public function init()
  {
    $this->buttonHtmlOptions['encode'] = false;
    $this->buttonHtmlOptions['id'] = 'js-subscribe-submit';
  }

  public function run()
  {
    $this->renderForm();
  }

  protected function renderForm()
  {
    $form = new \FForm('frontend.modules.subscribe.forms.SubscribeForm', Subscribe::model());
    $form->action = Yii::app()->createUrl('subscribe/subscribe');
    echo $form->render();

/*    $html = [];
    $html[] = CHtml::beginForm(Yii::app()->createUrl('subscribe/subscribe'), 'post', $this->formHtmlOptions);
    $html[] = CHtml::textField('email', '', ['class' => 'inp', 'placeholder' => 'E-mail']);
    $html[] = CHtml::htmlButton($this->buttonText, $this->buttonHtmlOptions);
    $html[] = CHtml::endForm();

    echo implode('', $html);*/
  }
}