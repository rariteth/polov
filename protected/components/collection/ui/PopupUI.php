<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\ui;

use \Yii, \CHtml, \CActiveRecord, \CJSON, \CMap, \FCollectionElementBehavior;

class PopupUI
{
  static $templateCounter = 0;

  public $formId = 'form-{keyCollection}';

  public $successMessageId = 'form-success-{keyCollection}';

  public $classShowButton = 'show-{keyCollection}';

  public $classCloseButton = 'close-{keyCollection}';

  public $classSubmitButton = 'submit-{keyCollection}';

  protected $popupId = 'popup-{keyCollection}';

  protected $popupContainer = 'div';

  protected $templates;

  protected $templateId = 'template-{keyCollection}-';

  /**
   * @var CollectionUI
   */
  protected $collectionUI;

  protected $id;

  protected $keyCollection;

  public function __construct(CollectionUI $collectionUI, $id, $keyCollection)
  {
    $this->collectionUI = $collectionUI;
    $this->keyCollection = $keyCollection;
    $this->id = $id.$this->keyCollection;

    $this->replaceKeyCollection($this->id);
  }

  /**
   * Строит кнопку для быстрого заказа
   * Пример:
   * <pre>
   *  $this->button(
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
   *
   * @param array|FCollectionElementBehavior|CActiveRecord $model
   * @param string $text текст кнопки
   * @param array $htmlOptions
   * @param array $formData массив данных которые будут подставлятся в попап быстрого заказа. Вместо данных можно использовать селектор для копирования содержимого блока. Формат задания селектора array('description:selector' => '.parent-block .description')
   *
   * @return string
   */
  public function button($model, $text = '', $htmlOptions = array(), $formData = array())
  {
    //Отслеживаем использование торговых предложений
    $basketObject = is_object($model) && $model->asa('offerBehavior') ? $model->getBasketObject() : $model;

    $this->collectionUI->appendHtmlOption($htmlOptions, $this->classShowButton);

    if( !empty($formData) )
      $this->collectionUI->appendHtmlOption($htmlOptions, CJSON::encode($formData), 'data-form-data');

    return CHtml::link($text, '#', CMap::mergeArray($this->collectionUI->prepareInputData($basketObject), $htmlOptions));
  }

  /**
   * Кнопка закрытия попапа быстрого заказа
   *
   * @param array $htmlOptions
   * @param string $text
   *
   * @return string
   */
  public function buttonClose($htmlOptions = array(), $text = '')
  {
    $this->collectionUI->appendHtmlOption($htmlOptions, $this->classCloseButton);

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function buttonSubmit($text = '', $htmlOptions = array())
  {
    $this->collectionUI->appendHtmlOption($htmlOptions, $this->classSubmitButton);

    return CHtml::button($text, $htmlOptions);
  }

  public function beginPopup($htmlOptions = array())
  {
    $this->collectionUI->appendHtmlOption($htmlOptions, $this->popupId, 'id');
    echo CHtml::tag($this->popupContainer, $htmlOptions, false, false);
  }

  public function endPopup()
  {
    echo CHtml::closeTag($this->popupContainer);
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

  public function registerScripts()
  {
    $this->registerScriptButton();
    $this->registerScriptButtonClose();
    $this->registerScriptButtonSubmit();
  }

  protected function registerScriptButton()
  {
    $this->registerScript("$('body').on('click', '.{$this->classShowButton}', function(e){
      e.preventDefault();

      var templates = ".CJSON::encode($this->templates).";
      var element = $(this).clone().data($(this).data());
      var data = element.data();
      var formdt = JSON.parse($(this).attr('data-form-data'));

      if( data != undefined && data['formData'] != undefined )
      {
        data['formData']['amount'] = data['amount'];
        if($(this).closest('.js-card-price-app').find('.spinner__units').length) data['formData']['amountSuffix'] = $('.js-card-price-app .spinner__units').html();
        else data['formData']['amountSuffix'] = formdt.amountSuffix;
        if($(this).closest('.js-card-price-app').find('.price-sum').length) data['formData']['sum'] = $('.js-card-price-app .price-sum').html();
        else data['formData']['sum'] = formdt.sum;
      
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

    
      var show{$this->id}Popup = function()
      {
        var target = $('#{$this->popupId}');
        $.overlayLoader(true, {
          node: target,
          onShow: function()
          {
            argilla.event.raise('show.popup', {'selector' : '{$this->popupId}'});
            setTimeout(function() {
              target.find('.autofocus-inp').focus();
            }, 300);
          },
          onHide: function() {argilla.event.raise('hide.popup', {'selector' : '{$this->popupId}'});}
         });
       }

      // var parentPopup = $(this).closest('.popup');
      // if( parentPopup.size() ) {
      //   debugger;
      //   $.overlayLoader(false, {node : parentPopup});
      //   setTimeout(function(){
      //     show{$this->id}Popup();
      //   }, 300);
      // }
      // else {
        show{$this->id}Popup();
      // }

      $('#{$this->formId}').show();
      $('#{$this->successMessageId}').hide();

      var classSubmitButton = '{$this->classSubmitButton}';
      $('.' + classSubmitButton).data(data);
    });");
  }

  protected function registerScriptButtonClose()
  {
    $this->registerScript("$('body').on('click', '.{$this->classCloseButton}', function(e){
      e.preventDefault();
      var target = $('#{$this->popupId}');
      $.overlayLoader(false, target);
    });");
  }

  protected function registerScriptButtonSubmit()
  {
    $this->registerScript("$('body').on('click', '.{$this->classSubmitButton}', function(e){
      e.preventDefault();

      var form = $('#{$this->formId}');
      var url = form.attr('action');
      var data = {'{$this->keyCollection}' : $(this).data(), 'action' : '$this->id'};

      argilla.event.raise('submit', $.extend({form: '{$this->id}'}, $(this).data()));

      $.post(url, $.param(data) + '&' + form.serialize(), function(resp) {
        argilla.event.raise('response', $.extend({form: '{$this->id}'}, resp));
        argilla.checkResponse(resp, form);
      }, 'json');
    });");
  }

  /**
   * @param $script
   * @param $position
   */
  protected function registerScript($script, $position = \CClientScript::POS_END)
  {
    $calls = debug_backtrace(0, 2);
    Yii::app()->clientScript->registerScript($calls[1]['function'].'#'.__CLASS__.'#'.$this->id, $script, $position);
  }

  protected function replaceKeyCollection($keyCollection)
  {
    foreach(get_object_vars($this) as $name => $value)
    {
      if( is_string($value) )
        $this->{$name} = strtr($value, array('{keyCollection}' => $keyCollection));
    }
  }
}