<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('zii.widgets.jui.CJuiProgressBar');
Yii::import('frontend.share.components.ProcessManager');
/**
 * Class ProcessWidget
 */
class ProcessWidget extends CJuiProgressBar
{
  public $processName;

  public $dependedBlockCssClass;

  public $container = 'div';

  protected $processManager;

  protected $hidden;

  /**
   * @var ProcessDataStructure
   */
  protected $dataStructure;

  public function init()
  {
    parent::init();

    $this->processManager = new ProcessManager($this->processName);
    $this->dataStructure = $this->processManager->getData();

    $this->value = $this->dataStructure->getCurrentItem();
    $this->options['max'] = $this->dataStructure->getTotalItems();
    $this->hidden = intval(!$this->dataStructure->isProcessing());
  }

  public function run()
  {
    echo CHtml::openTag($this->container, ['id' => $this->getContainerId(), 'style' => 'display: none;']);
    parent::run();
    echo CHtml::closeTag($this->container);

    $this->registerScript();
  }

  protected function registerScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__."#Script", "
      $(function() {
        var hidden = {$this->hidden};
        var container = $('#{$this->getContainerId()}');
        var dependedBlock = $('.{$this->dependedBlockCssClass}');
        var text = '".CHtml::encode($this->getText())."';
        if( hidden ) {
          container.hide();
          dependedBlock.show();
        } else {
          container.show();
          dependedBlock.hide();  
          jQuery('#yw1').children('div').append(text);
        }              
      });
    ");
  }

  protected function getContainerId()
  {
    return 'container-'.$this->getId();
  }

  protected function getText()
  {
    $text = [];
    $text[] = $this->dataStructure->getCurrentItem();
    $text[] = '/';
    $text[] = $this->dataStructure->getTotalItems();
    $text[] = '(mem: '.$this->dataStructure->getMemoryUsage().', maxMem: '.$this->dataStructure->getPeakMemoryUsage().')';
    $text[] = 'updated: '.date('H:i:s', $this->dataStructure->getUpdateTime());

    return implode(' ', $text);
  }
}