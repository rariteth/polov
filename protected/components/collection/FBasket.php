<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
class FBasket extends FCollectionUI
{
  static $templateCounter = 0;

  /**
   * Пример:
   * <pre>
   *  $this->basket = new FBasket('basket');
   *  $this->basket->collectionItemsForSum = array('options', 'parameters');
   *  или
   *  $this->basket->collectionItemsForSum = FBasket::COLLECTION_ITEMS_ROOT;
   * </pre>
   *
   * Ключи collectionItems стоимость которых нужно считать, если елементы не сгруппированы по индексу, то нужно указать ключ FBasket::COLLECTION_ITEMS_ROOT
   * @var mixed
   */
  public $collectionItemsForSum;

  public $classFastOrderShowButton = 'fast-order-show-{keyCollection}';

  public $classFastOrderCloseButton = 'fast-order-close-{keyCollection}';

  public $classSubmitFastOrderButton = 'fast-order-submit-{keyCollection}';

  public $classRepeatOrderButton = 'repeat-order-{keyCollection}';

  public $classTooltip = 'tooltip-{keyCollection}';

  public $fastOrderFormId = 'fast-order-form-{keyCollection}';

  public $fastOrderFormSuccessId = 'fast-order-form-success-{keyCollection}';

  protected $fastOrderFormPopupId = 'fast-order-popup-{keyCollection}';

  protected $fastOrderPopupContainer = 'div';

  protected $templates;

  protected $templateId = 'template-{keyCollection}-';

  protected $classOnCreditButton = 'js-on-credit-button';

  public function collectionItemSum($index = null)
  {
    $sum = 0;

    /**
     * @var FCollectionElementBehavior $element
     */
    foreach($this as $element)
    {
      $sum += $element->getCollectionItemSum($index);
    }

    return $sum;
  }

  public function getSumTotal()
  {
    $sum = 0;

    /**
     * @var FCollectionElementBehavior $element
     */
    foreach($this as $element)
    {
      $sum += $element->getSumTotal();
    }

    return $sum;
  }

  public function hasSpecialProducts()
  {
    foreach($this as $item)
    {
      $hasSpecial = $item instanceof ProductOffer ? $item->product->special_price : $item->special_price;
      if($hasSpecial)
        return true;
    }
    return false;
  }

  /**
   * Строит кнопку для быстрого заказа
   * Пример:
   * <pre>
   *  $this->basket->buttonFastOrder(
   *    $model,
   *   'Купить в один клик',
   *   array('class' => 'red'),
   *   array(
   *     'name' => $data->name,
   *     'url' => $data->url,
   *     'img' => $image ? $image->pre : '',
   *     'description:selector' => '.parent-block .description'
   *  ));
   * </pre>
   * @param array|FCollectionElementBehavior|CActiveRecord $model
   * @param string $text текст кнопки
   * @param array $htmlOptions
   * @param array $formData массив данных которые будут подставлятся в попап быстрого заказа. Вместо данных можно использовать селектор для копирования содержимого блока. Формат задания селектора array('description:selector' => '.parent-block .description')
   *
   * @return string
   */
  public function buttonFastOrder($model, $text = '', $htmlOptions = array(), $formData = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->classFastOrderShowButton);

    if( !empty($formData) )
      $this->appendHtmlOption($htmlOptions, CJSON::encode($formData), 'data-form-data');

    return CHtml::link($text, '#', CMap::mergeArray($this->prepareInputData($model), $htmlOptions));
  }

  /**
   * Кнопка закрытия попапа быстрого заказа
   * @param array $htmlOptions
   * @param string $text
   *
   * @return string
   */
  public function buttonFastOrderClose($htmlOptions = array(), $text = '')
  {
    $this->appendHtmlOption($htmlOptions, $this->classFastOrderCloseButton);

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function buttonSubmitFastOrder($text = '', $htmlOptions = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->classSubmitFastOrderButton);

    return CHtml::button($text, $htmlOptions);
  }

  public function buttonAddEmpty($text = '', $htmlOptions = array(), $buttonType = self::BT_ADD_ALWAYS)
  {
    $validationClass = 'not-empty-validation';
    $this->appendHtmlOption($htmlOptions, $validationClass, 'class');

    return parent::buttonAdd(array(), $text, $htmlOptions, $buttonType);
  }

  public function buttonRepeatOrder($orderId, $text = '', $htmlOptions = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->classRepeatOrderButton);
    $this->appendHtmlOption($htmlOptions, $orderId, 'data-order-id');

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function buttonOnCredit($content = 'Кредит', $htmlOptions = [], $basketButtonSelector)
  {
    $htmlOptions['data-dependence-selector'] = $basketButtonSelector;
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => $this->classOnCreditButton]);
    return CHtml::tag('span', $htmlOptions, $content);
  }

  public function beginFastOrderPopup($htmlOptions = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->fastOrderFormPopupId, 'id');
    echo CHtml::tag($this->fastOrderPopupContainer, $htmlOptions, false, false);
  }

  public function endFastOrderPopup()
  {
    echo CHtml::closeTag($this->fastOrderPopupContainer);
  }

  public function beginTemplate($htmlOptions = array(), $tag = 'div')
  {
    $htmlOptions['id'] = empty($htmlOptions['id']) ? $this->templateId.self::$templateCounter++ : $htmlOptions['id'];
    $this->templates[$htmlOptions['id']] = '';

    echo CHtml::tag($tag, $htmlOptions, false, false);
    ob_start();
  }

  public function endTemplate($tag = 'div')
  {
    end($this->templates);
    $id = key($this->templates);
    $this->templates[$id] = trim(strtr(ob_get_contents(), array("\n" => '', "\r" => '')));
    ob_end_clean();

    echo CHtml::closeTag($tag);
  }

  protected function registerScripts()
  {
    parent::registerScripts();

    $this->registerScriptButtonFastOrder();
    $this->registerScriptButtonFastOrderClose();
    $this->registerScriptButtonSubmitFastOrder();
    $this->registerScriptButtonRepeatOrder();
    $this->registerScriptButtonOnCredit();
  }

  protected function registerScriptButtonFastOrder()
  {
    $this->registerScript("$('body').on('click', '.{$this->classFastOrderShowButton}', function(e){
      e.preventDefault();

      var templates = ".CJSON::encode($this->templates).";
      var element = $(this).clone().data($(this).data());
      var data = element.data();

      if( data != undefined && data['formData'] != undefined )
      {
        for(templateId in templates)
        {
          if( templates.hasOwnProperty(templateId) )
          {
            var template = templates[templateId];

            for(key in data['formData'])
            {
              if( data['formData'].hasOwnProperty(key) )
              {
                var selectorKey = key.match(/(\w+):selector/)

                if( selectorKey )
                {
                  var replacedElement = $(data['formData'][key]);
                  if( replacedElement.length > 0 )
                    template = template.replace(new RegExp('{' + selectorKey[1] + '}', 'gi'), replacedElement.html());
                }
                else
                {
                  template = template.replace(new RegExp('{' + key + '}', 'gi'), data['formData'][key]);
                }
              }
            }

            $('#' + templateId).html(template);
          }
        }

        delete data['formData'];
      }

      var showFastOrderPopup = function()
      {
        var target = $('#{$this->fastOrderFormPopupId}');
        $.overlayLoader(true, {
          node: target,
          onShow: function()
          {
            setTimeout(function() {
              target.find('.autofocus-inp').focus();
            }, 300);
          }
         });
       }

      var parentPopup = $(this).closest('.popup');
      if( parentPopup.size() ) {
        debugger;
        $.overlayLoader(false, {node : parentPopup});
        setTimeout(function(){
          showFastOrderPopup();
        }, 300);
      }
      else {
        showFastOrderPopup();
      }

      $('#{$this->fastOrderFormId}').show();
      $('#{$this->fastOrderFormSuccessId}').hide();

      var classSubmitButton = '{$this->classSubmitFastOrderButton}';
      $('.' + classSubmitButton).data(data);
      window.CALLBACKS.eventBuyOneClickShow();
    });");
  }

  protected function registerScriptButtonFastOrderClose()
  {
    $this->registerScript("$('body').on('click', '.{$this->classFastOrderCloseButton}', function(e){
      e.preventDefault();
      var target = $('#{$this->fastOrderFormPopupId}');
      $.overlayLoader(false, target);
      window.CALLBACKS.eventBuyOneClickClose();
    });");
  }

  protected function registerScriptButtonSubmitFastOrder()
  {
    $this->registerScript("$('body').on('click', '.{$this->classSubmitFastOrderButton}', function(e){
      e.preventDefault();

      var form = $('#{$this->fastOrderFormId}');
      var url = form.attr('action');
      var data = {'{$this->keyCollection}' : $(this).data(), 'action' : 'fastOrder'};

      $.post(url, $.param(data) + '&' + form.serialize(), function(resp) {
        checkResponse(resp, form);
      }, 'json');
    });");
  }

  protected function registerScriptButtonRepeatOrder()
  {
    $url = Yii::app()->controller->createUrl('basket/repeatOrder');

    $this->registerScript("$('body, .{$this->classRepeatOrderButton}').on('click', '.{$this->classRepeatOrderButton}', function(e){
      e.preventDefault();

      var collection = $.fn.collection('{$this->keyCollection}');

      collection.send({
        'url' : '{$url}',
        'data' : {'order-id' : $(this).data('order-id')}
      });
    });");
  }

  protected function registerScriptButtonOnCredit()
  {
    $this->registerScript("$('body').on('click', '.{$this->classOnCreditButton}', function(e){
      e.preventDefault();
      var selector = $(this).data('dependence-selector');
      $(selector).data('onCredit', 1);
      $(selector).trigger('click');
    });", SClientScript::POS_LOAD);
  }
}