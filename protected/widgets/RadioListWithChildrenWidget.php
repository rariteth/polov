<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class RadioListWithChildrenWidget extends CWidget
{
  public $options;

  public $elementItems;

  public $model;

  public $attribute;

  public $childContainer = 'div';

  public $childContainerClass = 'child-form';

  /**
   * @var null|CForm|FForm
   */
  public $form = null;

  protected $template = '{input}{label}{childForm}';

  protected $name;

  protected $childFormAttribute = 'childValue';

  protected $ajaxValidation = true;

  public function init()
  {
    SHtml::resolveNameID($this->model, $this->attribute, $data);
    $this->name = $data['name'];
    $this->template = Arr::get($this->options, 'template');

    $this->options['template'] = [$this, 'template'];
  }

  public function run()
  {
    echo SHtml::activeRadioButtonList($this->model, $this->attribute, $this->elementItems, $this->options);
    $this->registerScript();
  }

  public function template($replace, $element = null, $htmlOptions)
  {
    $childForm = '';
    if( $element )
    {
      if( method_exists($element, 'getChildForm') )
      {
        if( $childFormData = $element->getChildForm($this->form) )
        {
          $childForm .= CHtml::openTag($this->childContainer, [
            'class' => 'child-form',
            'data-parent-id' => $htmlOptions['id'],
            'data-parent-name' => $this->name
          ]);
          $error = $this->renderError();
          $childForm .= $error;
          $childForm .= $childFormData;
          $childForm .= CHtml::closeTag($this->childContainer);
        }
      }

      $replace['childForm'] = $childForm;
    }

    $out = ViewHelper::replace($this->template, $replace);

    return $out;
  }

  protected function renderError()
  {
    $form = new CActiveForm();
    $form->enableAjaxValidation = $this->ajaxValidation;
    return $form->error($this->model, $this->childFormAttribute, [], $this->ajaxValidation);
  }

  protected function registerScript()
  {
    //Yii::app()->clientScript->registerScriptFile('js/argilla.radioListWithChildren.js');
    Yii::app()->clientScript->registerScript("#", "
      $('body')['argillaRadioListWithChildren']({childContainerClass : '$this->childContainerClass', name : '$this->name'});
    ");
  }
}