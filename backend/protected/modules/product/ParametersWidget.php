<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package
 */
class ParametersWidget extends CWidget
{
  /**
   * @var BProduct
   */
  public $model;

  /**
   * @var CActiveForm
   */
  public $form;

  /**
   * @var array $hideParameters - масив id параметров которые нужно скрыть
   */
  public $hideParameters = array();

  /**
   * @var array скрывает только контент оставляя заголовок
   */
  public $hideParametersContent = array();

  public $productParameterClass = 'BProductParam';

  /**
   * @var ProductParameterName[] $parameters
   */
  protected $parameters;

  public function init()
  {
    if( is_null($this->model) )
      throw new CHttpException(500, 'Укажите свойство model для виджета '.__CLASS__);

    if( is_null($this->form) )
      throw new CHttpException(500, 'Укажите свойство form для виджета '.__CLASS__);

    if( $this->model->asa('modificationBehavior') && $this->model->isModification())
    {
      $parent = $this->model->getParentModel();
      $this->model->section_id = $parent->section_id;
    }

    $parameterModel = $this->productParameterClass;
    $this->parameters = $parameterModel::model()->getParameters($this->model);
  }

  public function run()
  {
    if( !$this->isAvailable() )
      return;

    echo CHtml::openTag('div', array('class' => 'group-view box box-primary', 'id' => 'product-parameters'));
    echo CHtml::openTag('div', array('class' => 'box-header'));

    echo '<i class="fa fa-list-alt"></i><h3 class="box-title">Параметры</h3>';
    echo '<div class="box-tools pull-right"><button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button></div>';
    echo CHtml::closeTag('div');

    echo CHtml::openTag('div', array('class' => 'box-body filter-container'));
    $this->renderTable();
    echo CHtml::closeTag('div');
    echo CHtml::closeTag('div');
  }

  private function renderTable()
  {
    echo '<table class="items table table-striped table-bordered param-table">';
    echo '<tbody>';
    $this->renderBody();
    echo '</tbody>';
    echo '</table>';
  }

  private function renderBody()
  {
    foreach($this->parameters as $parameter)
    {
      if( $parameter->isGroup() )
      {
        echo '<tr><th colspan="2"><h4 class="text-light-blue">'.$parameter->name.'<h4></th></tr>';
      }
      else
      {
        if( in_array($parameter->id, $this->hideParameters) )
          echo '<tr style="display: none">';
        else
          echo '<tr>';
        echo '<th>';
        echo CHtml::label($parameter->name, null);
        echo '</th>';
        echo '<td>';

        if( in_array($parameter->id, $this->hideParametersContent) )
          echo '<div style="display: none">';
          $this->renderParameter($parameter);
        if( in_array($parameter->id, $this->hideParametersContent) )
          echo '</div><div style="text-align: center">Параметр скрыт</div>';
          echo '</td></tr>';
      }
    }
  }

  /**
   * @param BProductParamName $param
   */
  private function renderParameter($param)
  {
    if( $this->model->asa('productColorBehavior') && $this->model->getColorParameterId() == $param->id )
    {
      $this->renderColorParameter($param, true);
      return;
    }

    if( $this->model->asa('updateParameterColorGroupBehavior') && $this->model->colorGroupParameterId == $param->id )
    {
      $this->renderColorParameter($param, false);
      return;
    }

    switch($param->type)
    {
      case 'text':
      case 'slider':
        echo CHtml::tag('div', array(), false, false);
        echo CHtml::activeTextField($param, "[$param->id]value", array('class' => 'form-control'));
        echo CHtml::closeTag('div');
      break;

      case 'checkbox':
        echo CHtml::tag('div', array(), false, false);
        echo $this->form->checkBoxList($param, "[$param->id]value", CHtml::listData($param->variants, 'id', 'name'), array('template' => '<span class="col-md-3 {labelCssClass}"><label>{input}{label}</label></span>'));
        echo CHtml::closeTag('div');
      break;

      case 'select':
        echo CHtml::tag('div', array(), false, false);
        echo $this->form->dropDownList($param, "[$param->id]value", array('' => 'Не задано') + CHtml::listData($param->variants, 'id', 'name'), array('class' => 'form-control'));
        echo CHtml::closeTag('div');
      break;

      case 'radio':
        echo CHtml::tag('div', array(), false, false);
        echo $this->form->radioButtonList($param, "[$param->id]value", CHtml::listData($param->variants, 'id', 'name'), array('template' => '<span class="col-md-3 {labelCssClass}"><label>{input}{label}</label></span>'));
        echo CHtml::closeTag('div');
      break;
    }
  }

  /**
   * @param BProductParamName $param
   * @param boolean $image
   */
  private function renderColorParameter($param, $image)
  {
    $variants = array();

    foreach($param->variants as $i => $variant)
    {
      if($image )
        $variants[$variant->id] = CHtml::image($variant->getImage(), $variant->alt, array('style' => 'height: 25px; background: '.$variant->notice , 'title' => $variant->name, ));
      else
        $variants[$variant->id] = CHtml::tag('span', array('style' => 'display: block; height: 25px; width: 25px; background-color: '.$variant->notice , 'title' => $variant->name, ));

      if( is_array($param->value) && in_array($variant->id, $param->value) )
      {
        echo CHtml::tag('span', array('class' => 'checkbox'),
          CHtml::label($variants[$variant->id], null).
          CHtml::hiddenField("BProductParamName[$param->id][value][]", $variant->id)
        );
      }
    }
  }

  private function isAvailable()
  {
    return !$this->controller->popup && $this->controller->isUpdate();
  }

  private function renderCheckboxList(BProductParamName $parameter)
  {
    echo CHtml::tag('div', array('style' => 'float: left', 'class' => 'checkbox-list'), false, false);
    echo $this->form->checkBoxList($parameter, "[$parameter->id]value", CHtml::listData($parameter->variants, 'id', 'name'), array('template' => '<span class="{labelCssClass}">{input}{label}</span>'));
    echo CHtml::closeTag('div');

    $this->registerHighlightScript();
    $this->registerGroupListScript();
  }

  private function renderRadioList(BProductParamName $param)
  {
    echo CHtml::tag('div', array('style' => 'float: left', 'class' => 'radio-list'), false, false);
    echo $this->form->radioButtonList($param, "[$param->id]value", CHtml::listData($param->variants, 'id', 'name'), array('template' => '<span class="{labelCssClass}">{input}{label}</span>'));
    echo CHtml::closeTag('div');

    $this->registerGroupListScript();
    $this->registerHighlightScript();
    $this->disableRadioScript();
  }

  protected function disableRadioScript()
  {
    Yii::app()->clientScript->registerScript('disableRadioScript', "
      $(function() {
        var parentBlockSelector = '.radio-list';
        var unitSelectedSelector = 'span.radio input:checked';
      
        $(parentBlockSelector).on('mousedown', unitSelectedSelector, function() {
            if( this.checked ) {
              $(this).mouseup(function() {  
                var radio = this;
                setTimeout(function() { 
                    radio.checked = false; 
                }, 5); 
                $(this).unbind('mouseup');
              });
            }
        });      
      });
    ");
  }

  protected function registerHighlightScript()
  {
    Yii::app()->clientScript->registerCss('highlightCss', '
    .highlightedElement {
      border-radius: 7px; 
      background-color: #9eeeaf;
    }');

    Yii::app()->clientScript->registerScript('highlightListScript', "
      $(function() {
      
        var parentBlockSelector = '.checkbox-list, .radio-list';
        var unitSelector = 'span.checkbox, span.radio';
        var unitSelectedSelector = 'span.checkbox input:checked, span.radio input:checked';
      
        var highlight = function(parent) {
          parent.children(unitSelector).removeClass('highlightedElement');
          parent.find(unitSelectedSelector).parent().addClass('highlightedElement');
        };
  
        $(parentBlockSelector).on('click', unitSelector, function(e) {
          highlight($(this).closest(parentBlockSelector));
        });
  
        $(parentBlockSelector).each(function() {
          highlight($(this));
        });          
      });
    ");
  }

  protected function registerGroupListScript()
  {
    Yii::app()->clientScript->registerScript('groupListScript', "
      $(function() {    
        var maxOpened = 20;
        var parentBlockSelector = '.checkbox-list, .radio-list';
        var unitSelector = 'span.checkbox, span.radio';
        var unitSelectedSelector = 'span.checkbox input:checked, span.radio input:checked';
        
        var hideElements = function(parent, maxOpened) {
          if( parent.children(unitSelector).length > maxOpened ) {
            parent.children(unitSelector).hide();
            parent.find(unitSelectedSelector).parent().show();
            parent.append('<a href=\"#\" class=\"show-list-button\" style=\"color: #0063ee\">[+] Показать все</a>');
            parent.find('.hide-list-button').remove();
          }
        };    
          
        var showElements = function(parent) {
          parent.children(unitSelector).show();
          parent.append('<a href=\"#\" class=\"hide-list-button\" style=\"color: #0063ee\">[-] Скрыть не выбранные</a>');
          parent.find('.show-list-button').remove();
        };
  
        $(parentBlockSelector).on('click', '.show-list-button', function(e) {
          e.preventDefault();
          showElements($(this).closest(parentBlockSelector));
        });
        
        $(parentBlockSelector).on('click', '.hide-list-button', function(e) {
          e.preventDefault();
          hideElements($(this).closest(parentBlockSelector), maxOpened);
        });
        
        $(parentBlockSelector).each(function() {
          hideElements($(this), maxOpened);
        });          
      });
    ");
  }
}