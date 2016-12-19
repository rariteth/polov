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
        if( $childFormData = $element->getChildForm() )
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
    Yii::app()->clientScript->registerScript("#", "
      var bindingFormElement = function(name) {
      
        var formatName = function(name) {
          return name.replace('[', '\\\\[').replace(']', '\\\\]');
        };
      
        var refresh = function(name) {
          var selected = $('[name=' + formatName(name) + ']:checked');
        
          $('.{$this->childContainerClass}[data-parent-name=' + formatName(name) + ']').hide();
          
          if( selected.length > 0 )
            $('.{$this->childContainerClass}[data-parent-id=' + selected.attr('id') + ']').show();
        };
      
        var selector = '[name=' + formatName(name) + ']';
        
        $(selector).on('change', function() {
          var id = $(this).attr('id');
          var value = $(this).val();
          var checked = $(this).prop('checked');
          var name = $(this).attr('name');
          
          refresh(name);
           
          /* 
          console.log('change');
          console.log(id);
          console.log(value);
          console.log(checked);
          console.log(name);
          */
        });
        
        refresh(name);
      };
      
      bindingFormElement('{$this->name}');
    ");
  }
}