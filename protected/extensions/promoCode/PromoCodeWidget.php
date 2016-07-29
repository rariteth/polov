<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример использования:
 * $this->widget('frontend.extensions.promoCode.PromoCodeWidget', array('submitCssClass' => 'js-submit-code'))
 */

/**
 * Class PromoCodeWidget
 * @property $submitCssClass - css class ссылок переход по которым будет перехвачен
 */
class PromoCodeWidget extends CWidget
{
  const PROMO_KEY = 'promoCode';

  const ERROR_WRONG_CODE = 'wrongCode';

  const ERROR_EMPTY_CODE = 'emptyCode';

  public $beforeAjaxScript = '';

  public $afterAjaxScript = '';

  public $htmlOptions = array('class' => 'inp');

  public $nextStep = array('');

  public $submitCssClass = 'js-submit-promo-code';

  public $wrongCodeMessage = 'ПРОМО-КОД НЕ ВЕРНЫЙ';

  public $emptyCodeMessage = 'ПРОМО-КОД НЕ УКАЗАН';

  public function init()
  {
    if( empty($this->submitCssClass) )
      throw new RequiredPropertiesException(__CLASS__, 'submitCssClass');
  }

  public function getCode()
  {
    $data = Yii::app()->session->get(self::PROMO_KEY);

    return ($data ? $data['code'] : '');
  }

  public function run()
  {
    $inputOptions = Arr::mergeElement($this->htmlOptions, array('class' => 'promo-code-input'));

    if( $this->getCode() )
      $inputOptions = Arr::mergeElement($inputOptions, array('class' => 'success'));

    $errorMessageOptions = array(
      'class' => 'promo-code-hint error js-promo-code-message',
      'style' => 'display: none'
    );

    $this->renderForm($inputOptions, $errorMessageOptions);
  }

  private function renderForm($inputOptions, $errorMessageOptions)
  {
    echo CHtml::beginForm(Yii::app()->createUrl('promoCode/apply'), 'post', array('id' => $this->getId(), 'class' => 'promo-code-form'));
    echo CHtml::textField(self::PROMO_KEY, self::getCode(), $inputOptions);
    echo CHtml::button('Применить', array("class" => "btn green-btn promo-code-submit-btn {$this->submitCssClass}"));
    echo CHtml::tag('div', $errorMessageOptions, '');
    echo CHtml::endForm();

    $this->registerScript();
  }

  private function registerScript()
  {
    $errors = array(
      self::ERROR_WRONG_CODE => $this->wrongCodeMessage,
      self::ERROR_EMPTY_CODE => $this->emptyCodeMessage,
    );

    Yii::app()->clientScript->registerScript(__CLASS__.'#Script', "

    $('body').on('click', '.{$this->submitCssClass}', function(e) {
      e.preventDefault();
      var form = $('#{$this->getId()}');
      var data = {
        'promoCode' : $('#".self::PROMO_KEY."').val()
      };

      $.post(form.attr('action'), data, function(data) {
        if( data.error == null )
        {
          $('.promo-code-input').addClass('success');
          $('.js-promo-code-message').hide();

          $.fn.collection('".Yii::app()->controller->basket->keyCollection."').send({
            'action' : 'refresh',
            'beforeAjaxScript' : function(element, data, action) {{$this->beforeAjaxScript}},
            'afterAjaxScript' : function(element, data, action, response) {{$this->afterAjaxScript}}
          });
        }
        else
        {
          if( data.error == '".self::ERROR_EMPTY_CODE."' )
          {
            $('.promo-code-input').removeClass('success').removeClass('error');
          }
          else
          {
            $('.promo-code-input').addClass('error').removeClass('success');
          }

          var promoCodeErrors = ".CJSON::encode($errors).";
          $('.js-promo-code-message').html(promoCodeErrors[data.error]);
          $('.js-promo-code-message').show();
        }
      }, 'json');
    });
    ");

    Yii::app()->clientScript->registerCss(__CLASS__.'#Css', "
    .promo-code-input.success {
      background-color: green;
    }
    .promo-code-input.error {
      background-color: red;
    }
    ");
  }
}