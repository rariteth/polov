<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\process\widget;

use argilla\core\process\component\ProcessFileStorage;
use argilla\core\process\component\ProgressProcessStatus;
use CHtml;
use ProcessDataStructure;
use Yii, CJuiProgressBar;
Yii::import('zii.widgets.jui.CJuiProgressBar');

/**
 * Class ProgressProcessWidget
 */
class ProgressProcessWidget extends CJuiProgressBar
{
  public $processName;

  public $dependedBlockCssClass;

  public $container = 'div';

  public $containerCssClass = 'argilla-process progress active';

  protected $hidden;

  /**
   * @var ProcessDataStructure
   */
  protected $dataStructure;

  /** @var ProgressProcessStatus */
  protected $processStatus;

  public function init()
  {
    parent::init();

    $storage = new ProcessFileStorage($this->processName);
    if( !($this->processStatus = $storage->extractProcessStatus()) )
      return;

    $this->value = $this->processStatus->getProgressValue();
    $this->options['max'] = $this->processStatus->getProgressMaxValue();
    $this->hidden = intval(!$this->processStatus->isRunning());
    $this->htmlOptions = ['class' => 'progress-sm'];
  }

  public function run()
  {
    echo CHtml::openTag($this->container, [
      'id' => $this->getContainerId(),
      'style' => 'display: none;',
      'class' => $this->containerCssClass,
      'data-process' => $this->processName,
      'data-depended' => $this->dependedBlockCssClass,
      'data-hidden' => $this->hidden,
    ]);
    parent::run();

    $text = isset($this->processStatus) ? $this->processStatus->getProgressValue().'/'.$this->processStatus->getProgressMaxValue() : '';
    echo CHtml::tag('div', ['class' => 'process-info pull-right text-sm'], $text);
    echo CHtml::closeTag($this->container);

    $this->registerScript();
  }

  protected function registerScript()
  {
    $options = [
      'debug' => false,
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
