<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BTreeGridView extends BGridView
{
  public function renderScripts()
  {
    parent::renderScripts();

    Yii::app()->clientScript->registerCssFile('/backend/css/jquery.treegrid.css');

    $this->initTreeScript();
  }

  protected function initTreeScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'#'.$this->getId(), "
      document.addEventListener('DOMContentLoaded', function() {
        $(function() {

          function initTree()
          {
            $('#".$this->getId()." table.table').treegrid({
              'initialState': 'collapsed',
              'saveState': true
            });
          }

          initTree();

          jQuery.fn.yiiGridView.addObserver('".$this->getId()."', function() {
            initTree();
          });

        });
      });
    ", SClientScript::POS_END);
  }
}
