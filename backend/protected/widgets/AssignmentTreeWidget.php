<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentTreeWidget extends CWidget
{
  public $data;
  
  public function init()
  {
  
  }
  
  public function run()
  {
    $this->renderHtml();
    $this->registerScripts();
  }
  
  protected function renderHtml()
  {
    $html = CHtml::tag('h4', [], 'Раздел&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(#Id раздела)&nbsp;&nbsp;&nbsp;&nbsp;[раздел по умолчанию]');
    $html .= CHtml::openTag('div', ['class' => 'checkboxes-tree']);
    $html .= $this->renderNodeList($this->data);
    $html .= CHtml::closeTag('div');
    
    echo $html;
  }
  
  protected function renderNodeList($data)
  {
    $html = '';
    
    foreach($data as $item)
    {
      $html .= $this->renderNode($item);
    }
    
    return $html;
  }
  
  protected function renderNode($item)
  {
    $html = CHtml::openTag('div', ['class' => 'spoiler']);
    if( !empty($item['children']) )
    {
      $html .= CHtml::tag('span', ['class' => 'spoiler-anchor'], '');
      $html .= $this->renderElement($item);
      $html .= CHtml::openTag('div', ['class' => 'spoiler-body']);
      $html .= $this->renderNodeList($item['children']);
      $html .= CHtml::closeTag('div');
    }
    else
    {
      $html .= $this->renderElement($item);
    }
    $html .= CHtml::closeTag('div');
    
    return $html;
  }
  
  protected function renderElement($item)
  {
    $html = CHtml::openTag('div');
    $html .= CHtml::label(
      CHtml::checkBox($item['name'],
        !empty($item['selected']), ['value' => $item['id']])
      .' '
      .$item['text'],
      null);
    $html .= '&nbsp;';
    if(empty($item['children'])) $html .= '(#'.$item['id'].')';
    $html .= '&nbsp;&nbsp;&nbsp;';
      
    $html .= CHtml::tag('span', [], CHtml::radioButton($item['nameDefault'], !empty($item['selectedDefault']), ['value' => $item['name']]));
    
    
    $html .= CHtml::closeTag('div');
    
    return $html;
  }
  
  protected function getJsonData()
  {
    return json_encode($this->data);
  }
  
  protected function registerScripts()
  {
    Yii::app()->clientScript->registerScript($this->getId().'#Scritp', "
    $(function() {
      $('.checkboxes-tree .spoiler-anchor').click(function() {
        $(this).closest('.spoiler').toggleClass('expanded');
      });

      var openSelected = function() {
        $('.checkboxes-tree input:checked').each(function() {

          $(this).parents('.spoiler').each(function(){
            if( !$(this).hasClass('expanded') )
              $(this).addClass('expanded');
          });
        });
      }

      $('.checkboxes-tree input').change(function() {
        var self = $(this);
        if ( self.prop('checked') ) {
          self.parents('.spoiler').find('> div > label > input').prop('checked', true);
        } else {
          self.closest('.spoiler').find('input').prop('checked', false);
        }
      });

      openSelected();

    });
    ", SClientScript::POS_READY);
  }
}