<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример использования:
 * $this->widget('frontend.extensions.promoCode.PromoCodeWidget', [])
 */
Yii::import('frontend.extensions.promoCode.PromoMessages');
/**
 * Class PromoCodeWidget
 */
class PromoCodeWidget extends CWidget
{
  public $fieldName = 'promoCode';

  public $template = '{input}{submitButton}{clearButton}{error}';

  public $beforeAjaxScript = '';

  public $afterAjaxScript = '';

  public $htmlOptions = ['class' => 'inp'];

  public $submitButtonCssClass = '';

  public $clearButtonCssClass = '';

  protected $submitSelector = 'js-submit-promo-code';

  protected $clearSelector = 'js-clear-promo-code';

  /**
   * @var PromoManager $promo
   */
  protected $promo;

  public function init()
  {
    $this->promo = Yii::app()->promo;
  }

  public function run()
  {
    $inputOptions = Arr::mergeElement($this->htmlOptions, ['class' => 'promo-code-input']);

    if( $this->promo->getCode() )
      $inputOptions = Arr::mergeElement($inputOptions, ['class' => 'success']);

    $errorMessageOptions = [
      'class' => 'promo-code-hint error js-promo-code-message',
      'style' => 'display: none'
    ];

    $this->renderForm($inputOptions, $errorMessageOptions);
  }

  private function renderForm($inputOptions, $errorMessageOptions)
  {
    $html = CHtml::beginForm(Yii::app()->createUrl('promoCode/apply'), 'post', [
      'id' => $this->getId(),
      'class' => 'form two-columns-form basket-form promo-code-form'
    ]);

    $html .= '<fieldset>';
    $html .= ViewHelper::replace($this->template, array(
      'input' => CHtml::textField($this->fieldName, $this->promo->getCode(), $inputOptions),
      'submitButton' => $this->getSubmitButton(),
      'clearButton' => $this->getClearButton(),
      'error' => CHtml::tag('div', $errorMessageOptions, '')
    ));
    $html .= '</fieldset>';
    $html .= CHtml::endForm();

    echo $html;
    $this->registerScript();
  }

  private function getSubmitButton()
  {
    $htmlOptions = ['class' => $this->submitButtonCssClass];
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => $this->submitSelector]);

    if( $this->promo->getCode() )
      $htmlOptions['style'] = 'display: none;';

    return CHtml::button('Применить', $htmlOptions);
  }

  private function getClearButton()
  {
    $htmlOptions = ['class' => $this->clearButtonCssClass];
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => $this->clearSelector]);

    if( !$this->promo->getCode() )
      $htmlOptions['style'] = 'display: none;';

    return CHtml::button('Очистить', $htmlOptions);
  }

  private function registerScript()
  {
    $errors = (new PromoMessages)->getMessageList();

    Yii::app()->clientScript->registerScript(__CLASS__.'#Script', "
    $(function() {
      var form = $('#{$this->getId()}');
      var codeInput = $('#{$this->fieldName}');
      var submitSelector = '.{$this->submitSelector}';
      var clearSelector = '.{$this->clearSelector}';
      var promoCodeErrors = ".CJSON::encode($errors).";
              
      var processResponse = function(data, action) {
        if(action == 'clear')
        {
          codeInput.val('');
          $('.promo-code-input').removeClass('success').removeClass('error');
          $('.js-promo-code-message').hide();   
          showSubmit();
        }
        else if( data.error === '".PromoMessages::SUCCESS."' )
        {      
          $('.promo-code-input').removeClass('error').addClass('success');
          $('.js-promo-code-message').html(promoCodeErrors[data.error]);
          $('.js-promo-code-message').show();
          codeInput.val(codeInput.val().trim());
          hideSubmit();
        }
        else
        {
          if( data.error == '".PromoMessages::ERROR_EMPTY_CODE."' )
          {
            $('.promo-code-input').removeClass('success').removeClass('error');
          }
          else
          {
            $('.promo-code-input').addClass('error').removeClass('success');
          }

          $('.js-promo-code-message').html(promoCodeErrors[data.error]);
          $('.js-promo-code-message').show();
          showSubmit();    
        }
      };      
      
      var showSubmit = function() {
        $(submitSelector).show();
        $(clearSelector).hide();   
      };

      var hideSubmit = function() {
        $(submitSelector).hide();
        $(clearSelector).show();      
      };
      
      var doAction = function(action) {
        var data = {
          action : action,
          promoCode : codeInput.val()
        };
        
        $.post(form.attr('action'), data, function(responseData) {
          processResponse(responseData, action);
          
          $.fn.collection('".Yii::app()->controller->basket->keyCollection."').send({
            'action' : 'refresh',
            'beforeAjaxScript' : function(element, data, action) {{$this->beforeAjaxScript}},
            'afterAjaxScript' : function(element, data, action, response) {{$this->afterAjaxScript}}
          });
        }, 'json');        
      };
      
      var submit = function() {
        doAction('submit');
      };
      
      var clear = function() {
        doAction('clear');
      };
      
      $('body').on('keypress', '#".$this->fieldName."', function(e) {
        if( e.which == '13' ) {
          e.preventDefault();
          $(submitSelector).trigger('click');
        }
      });

      $('body').on('click', submitSelector, function(e) {
        e.preventDefault();
        submit();
      });
      
      $('body').on('click', clearSelector, function(e) {
        e.preventDefault();
        clear();
      });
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