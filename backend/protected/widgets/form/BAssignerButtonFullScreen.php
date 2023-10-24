<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BAssignerButtonFullScreen extends BButton
{
  public $assignerOptions = array();

  public $bindHandlerByClass = null;

  public function run()
  {
    $id = Arr::get($this->htmlOptions, 'id', $this->getId());
    $this->htmlOptions['id'] = $id;

    if( $this->bindHandlerByClass )
      $this->htmlOptions['class'] = Arr::get($this->htmlOptions, 'class', '').' '.$this->bindHandlerByClass;

    parent::run();

    $this->registerAssignerButtonScript($id);
  }

  public function registerAssignerButtonScript($id)
  {
    $selectSelector = $this->bindHandlerByClass ? '.'.$this->bindHandlerByClass : '#'.$id;

    Yii::app()->clientScript->registerScript('AssignerButtonScript'.$selectSelector, "
      jQuery(document).on('click', '{$selectSelector}', function(e){
        e.preventDefault();
        assigner.apply(this, ".CJavaScript::encode($this->assignerOptions).");
        
        jQuery('#main-assign').css({'height':'100%','width':'100%','top':'0','left':'0'});

        jQuery('#main-assign iframe').css({'height':'100vh','width':'100%','margin':'0'});
        
        jQuery('#main-assign .SUI_editor_popup').eq(0).hide();
        
        jQuery('#main-assign .SUI_editor_popup').eq(1).css({'width':'auto','left':'inherit','right':'10px'})
        
        jQuery('#assignerbottom_0').css({'width':'150px','padding':'3px'});
      });
    ");
  }
}