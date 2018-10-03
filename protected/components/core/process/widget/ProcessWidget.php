<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пимер подключения во view:
 * <div class="button-import-product">
 *   <?php
 *   $this->widget('BButton', [
 *     'type' => 'primary',
 *     'label' => 'Начать',
 *     'htmlOptions' => [
 *       'name' => 'action',
 *       'value' => 'index',
 *       'class' => 'btn-flat',
 *     ],
 *     'url' => $this->createUrl('/import/startImportProduct'),
 *   ]);
 *   ?>
 * </div>
 * <?php
 *   $this->widget(\argilla\core\process\widget\ProcessWidget::class, [
 *     'processName' => 'ImportProduct',
 *     'dependedBlockCssClass' => 'button-import-product',
 * ]);?>
 */

namespace argilla\core\process\widget;

use Yii, CWidget, CHtml;
use CException;

/**
 * Class ProcessWidget
 */
class ProcessWidget extends CWidget
{
  public $processName;

  public $dependedBlockCssClass;

  public $container = 'div';

  public $containerCssClass = 'argilla-process-status';

  protected $text;

  /**
   * @throws CException
   */
  public function run()
  {
    $options = [
      'id' => $this->getContainerId(),
      'class' => $this->containerCssClass,
      'data-process' => $this->processName,
      'data-depended' => $this->dependedBlockCssClass,
    ];

    $options['style'] = 'display: none;';

    echo CHtml::openTag($this->container, $options);
    echo CHtml::tag('div', ['class' => 'process-info'], $this->text);
    echo CHtml::closeTag($this->container);
    $this->registerScript();
  }

  /**
   * @throws CException
   */
  protected function registerScript()
  {
    $options = [
      'debug' => false,
    ];
    Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish(__DIR__.'/publish/js/process.js'));
    Yii::app()->clientScript->registerScript(__CLASS__."#Script", "
      $($('.{$this->containerCssClass}').get(0))['argillaProcessDispatcher'](".json_encode($options).");
    ");
  }

  protected function getContainerId()
  {
    return 'container-'.$this->getId();
  }
}