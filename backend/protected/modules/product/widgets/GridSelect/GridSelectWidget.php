<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class GridSelectWidget extends CWidget
{
  public function init()
  {
    parent::init();
  }

  public function run()
  {
    $path = Yii::app()->assetManager->publish(dirname(__FILE__).'/views/js');
    Yii::app()->clientScript->registerScriptFile($path.'/select.js');
    Yii::app()->controller->renderPartial('backend.modules.product.widgets.GridSelect.views.button_select_on_page', []);
  }
}