<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\widget;

use CHtml;
use Yii, CWidget;

/**
 * Class ProgressProcessWidget
 */
class ProgressProcessWidget extends CWidget
{
  public $processName;

  public $dependedBlockCssClass;

  protected $hidden;

  public function run()
  {
    echo CHtml::openTag('div', [
      'id' => $this->getContainerId(),
      'style' => 'display: none;',
      'data-process' => $this->processName,
      'data-depended' => $this->dependedBlockCssClass,
    ]);

    echo CHtml::openTag('div', ['class' => 'argilla-process progress sm']);
    echo CHtml::tag('div', [
      'class' => 'progress-bar progress-bar-success progress-bar-striped',
      'role' => 'progressbar',
      'style' => 'width: 0%',
      'aria-valuenow' => '0',
      'aria-valuemin' => '0',
      'aria-valuemax' => '100'
    ], '');
    echo CHtml::closeTag('div');
    echo CHtml::tag('div', [
      'class' => 'progress-label pull-right text-sm',
      'style' => 'margin-top: -15px'
    ], '');
    echo CHtml::closeTag('div');

    $this->registerScript();
  }

  protected function registerScript()
  {
    $options = [
      'debug' => false,
      'updateInterval' => 1000
    ];
    Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish(__DIR__.'/publish/js/process.js'));
    Yii::app()->clientScript->registerScript(__CLASS__."#Script", "
      $($('#{$this->getContainerId()}').get(0))['argillaProcessDispatcher'](".json_encode($options).");
    ");
  }

  protected function getContainerId()
  {
    return 'container-'.$this->getId();
  }
}
