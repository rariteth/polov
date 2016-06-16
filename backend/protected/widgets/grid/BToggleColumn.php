<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.jtogglecolumn.JToggleColumn');
class BToggleColumn extends JToggleColumn
{
  /**
   * Initializes the default buttons (toggle).
   */
  protected function initDefaultButtons()
  {
    if( $this->checkedButtonLabel === null )
      $this->checkedButtonLabel = Yii::t('toggle_column', 'Выключить');
    if( $this->uncheckedButtonLabel === null )
      $this->uncheckedButtonLabel = Yii::t('toggle_column', 'Включить');
    if( $this->checkedButtonImageUrl === null )
      $this->checkedButtonImageUrl = $this->getAssetsUrl().'/toggle-on.png';
    if( $this->uncheckedButtonImageUrl === null )
      $this->uncheckedButtonImageUrl = $this->getAssetsUrl().'/toggle-off.png';

    if( $this->action === null )
      $this->action = 'toggle';

    if( !isset($this->toggle_button['htmlOptions']) )
      $this->toggle_button['htmlOptions'] = array('rel' => 'tooltip');

    $this->toggle_button['htmlOptions']['data-alt-on'] = $this->checkedButtonLabel;
    $this->toggle_button['htmlOptions']['data-alt-off'] = $this->uncheckedButtonLabel;
    $this->toggle_button['htmlOptions']['data-src-on'] = $this->checkedButtonImageUrl;
    $this->toggle_button['htmlOptions']['data-src-off'] = $this->uncheckedButtonImageUrl;

    $this->toggle_button = array(
      'url' => $this->ajaxUrl ? $this->ajaxUrl : 'Yii::app()->controller->createUrl("'.$this->action.'", array("id" => $data["primaryKey"], "attribute" => "'.$this->name.'"))',
      'options' => CMap::mergeArray(array('class' => $this->name.'_toggle'), $this->toggle_button['htmlOptions']),
    );

    if( Yii::app()->request->enableCsrfValidation )
    {
      $csrfTokenName = Yii::app()->request->csrfTokenName;
      $csrfToken = Yii::app()->request->csrfToken;
      $csrf = "\n\t\tdata:{ '$csrfTokenName':'$csrfToken', 'returnStatus' : 1},";
    }
    else
      $csrf = "\n\t\tdata:{'returnStatus' : 1},";

    $this->toggle_button['click'] = <<<EOD
function() {
	var th=this;
	var self=$(this);
	$.fn.yiiGridView.update('{$this->grid->id}', {
		type:'POST',
		url:$(this).attr('href'),$csrf
		success:function(data) {
		  var img = self.find('img');
		  if( data == 'on' )
		  {
		    self.attr('title', self.data('alt-on'));
        img.attr('alt', self.data('alt-on'));
        img.attr('src', self.data('src-on'));
		  }
		  else if( data == 'off' )
		  {
		    self.attr('title', self.data('alt-off'));
        img.attr('alt', self.data('alt-off'));
        img.attr('src', self.data('src-off'));
		  }
		  else
		  {
		    $.fn.yiiGridView.update('{$this->grid->id}');
		  }
		},
		ajaxUpdate:true
	});
	return false;
}
EOD;
  }

  /**
   * Registers the client scripts for the button column.
   */
  protected function registerClientScript()
  {
    $js = array();

    $function = CJavaScript::encode($this->toggle_button['click']);
    $class = preg_replace('/\s+/', '.', $this->toggle_button['options']['class']);
    $js[] = "jQuery('body').on('click', '#{$this->grid->id} a.{$class}', $function);";

    if( $js !== array() )
      Yii::app()->clientScript->registerScript(__CLASS__.'#'.$this->id, implode("\n", $js));
  }
}