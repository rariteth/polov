<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример использования:
 * $this->widget('frontend.extensions.promoCode.PromoCodeWidget', array('submitCssClass' => 'js-submit-code'))
 */
Yii::import('frontend.extensions.promoCode.PromoErrors');
/**
 * Class PromoCodeWidget
 * @property $submitCssClass - css class ссылок переход по которым будет перехвачен
 */
class PromoCodeWidget extends CWidget
{
  public $fieldName = 'promoCode';

  public $template = '{input}{button}{error}';

  public $beforeAjaxScript = '';

  public $afterAjaxScript = '';

  public $htmlOptions = array('class' => 'inp');

  public $submitCssClass = 'js-submit-promo-code';

  /**
   * @var PromoManager $promo
   */
  protected $promo;

  public function init()
  {
    if( empty($this->submitCssClass) )
      throw new RequiredPropertiesException(__CLASS__, 'submitCssClass');

    $this->promo = Yii::app()->promo;
  }

  public function run()
  {
    $inputOptions = Arr::mergeElement($this->htmlOptions, array('class' => 'promo-code-input'));

    if( $this->promo->getCode() )
      $inputOptions = Arr::mergeElement($inputOptions, array('class' => 'success'));

    $errorMessageOptions = array(
      'class' => 'promo-code-hint error js-promo-code-message',
      'style' => 'display: none'
    );

    $this->renderForm($inputOptions, $errorMessageOptions);
  }

  private function renderForm($inputOptions, $errorMessageOptions)
  {
    $html = CHtml::beginForm(Yii::app()->createUrl('promoCode/apply'), 'post', array('id' => $this->getId(), 'class' => 'form two-columns-form basket-form promo-code-form'));
    $html .= '<fieldset>';
    $html .= ViewHelper::replace($this->template, array(
      'input' => CHtml::textField($this->fieldName, $this->promo->getCode(), $inputOptions),
      'button' => CHtml::button('Применить', array("class" => "center btn green-btn h33btn p12btn uppercase s19 medium promo-code-submit-btn {$this->submitCssClass}")),
      'error' => CHtml::tag('div', $errorMessageOptions, '')
    ));
    $html .= '</fieldset>';
    $html .= CHtml::endForm();

    echo $html;
    $this->registerScript();
  }

  private function registerScript()
  {
    $errors = (new PromoErrors)->getErrorList();

    Yii::app()->clientScript->registerScript(__CLASS__.'#Script', "

    $('body').on('keypress', '#".$this->fieldName."', function(e) {
      if( e.which == '13' ) {
        e.preventDefault();
        $('.{$this->submitCssClass}').trigger('click');
      }
    });

    $('body').on('click', '.{$this->submitCssClass}', function(e) {
      e.preventDefault();
      var form = $('#{$this->getId()}');
      var data = {
        'promoCode' : $('#".$this->fieldName."').val()
      };

      $.post(form.attr('action'), data, function(data) {
        if( data.error != null )
        {
          if( data.error == '".PromoErrors::ERROR_EMPTY_CODE."' )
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
        else
        {
          $('.promo-code-input').removeClass('error').addClass('success');
          $('.js-promo-code-message').hide();
        }

        $.fn.collection('".Yii::app()->controller->basket->keyCollection."').send({
          'action' : 'refresh',
          'beforeAjaxScript' : function(element, data, action) {{$this->beforeAjaxScript}},
          'afterAjaxScript' : function(element, data, action, response) {{$this->afterAjaxScript}}
        });

      }, 'json');
    });
    ");

    Yii::app()->clientScript->registerCss(__CLASS__.'#Css', "
      .promo-code-input.success {
        background-color: rgba(77, 243, 34, 0.45);
      }
      .promo-code-input.error {
        background-color: #ffc0b4;
      }
    ");
  }
}