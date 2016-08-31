<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример использования в формах:
 *
 * 'delivery_type_item_id' => [
 *   'type' => 'FormInputWidget',
 *   'visible' => true,
 *   'layout' => '<div class="form-row"><div class="form-field">{input} {hint}{error}</div></div>',
 *   'coreType' => 'radiolist',
 *   'options' => [
 *     'template' => '<div class="radio-field">{input}{label}{childrenForm}</div>',
 *     'attributeValue' => 'id',
 *     'attributeLabel' => 'label'
 *   ],
 *   'elementItems' => OrderDeliveryType::model()->regionScope()->findAll(),
 * ],
 */
/**
 * Class FormInputWidget
 */
class FormInputWidget extends CWidget
{
  public $options;

  public $elementItems;

  public $model;

  public $attribute;

  public $coreType;

  public function init()
  {
  }

  public function run()
  {
    echo $this->renderElement();
  }

  protected function renderElement()
  {
    $method = FFormInputElement::$coreTypes[$this->coreType];

    if( strpos($method, 'List') !== false )
      return SHtml::$method($this->model, $this->attribute, $this->elementItems, $this->options);
    else
      return SHtml::$method($this->model, $this->attribute, $this->options);
  }
}