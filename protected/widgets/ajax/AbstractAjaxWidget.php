<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAjaxWidget extends CWidget
{
  /**
   * @var string id виджета
   */
  public $id;

  /**
   * @var string текс кнопки
   */
  public $text = '';

  public $ajaxUrl;

  /**
   * @var array html опции кнопки
   */
  public $buttonOptions = array();

  /**
   * @var array данные передаваемые ajax-ом
   */
  public $ajaxData = array();

  /**
   * @var string класс кнопки на который повесится обработчик
   */
  public $selectorClass;

  public $template = '{button}{block}';

  public $ajaxBlockTag = 'div';

  public $ajaxBlockOptions = array();

  public $ajaxBlockContent = ' ';

  public $debug = false;

  public function init()
  {
    if( is_null($this->id) )
      throw new RequiredPropertiesException(get_class($this), 'id');

    if( is_null($this->ajaxData) )
      throw new RequiredPropertiesException(get_class($this), 'ajaxData');

    if( is_null($this->selectorClass) )
      throw new RequiredPropertiesException(get_class($this), 'selectorClass');
  }

  public function run()
  {
    $html = ViewHelper::replace($this->template, array(
      'button' => $this->renderButton($this->text, $this->ajaxUrl, $this->buttonOptions),
      'block' => $this->renderAjaxBlock()
    ));

    echo $html;

    $this->renderScript();
  }

  protected function renderButton($text, $ajaxUrl, $htmlOptions = array())
  {
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => $this->selectorClass]);

    $ajaxData = [];
    foreach($this->ajaxData as $attribute => $value)
    {
      $ajaxData['data-'.$attribute] = $value;
    }
    if( !empty($ajaxData) )
      $htmlOptions = Arr::mergeAssoc($htmlOptions, $ajaxData);

    return CHtml::link($text, $ajaxUrl, $htmlOptions);
  }

  protected function renderAjaxBlock()
  {
    return CHtml::tag($this->ajaxBlockTag, $this->ajaxBlockOptions, $this->ajaxBlockContent);
  }

  protected function renderScript()
  {
    $options = [
      'id' => $this->id,
      'debug' => $this->debug,
      'selector' => '.'.$this->selectorClass
    ];

    //Yii::app()->clientScript->registerScriptFile('js/src/vendor/jquery_plugins/argilla.ajax.js', SClientScript::POS_END);
    Yii::app()->clientScript->registerScript(__CLASS__."#".$this->id, "
     $('body')['argillaAjax'](".CJSON::encode($options).");
    ", SClientScript::POS_READY);
  }
}