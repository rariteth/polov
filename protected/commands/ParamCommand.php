<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.product.ParamManager');

class ParamCommand extends LoggingCommand
{
  /**
   * @var ParamManager
   */
  protected $paramManager;

  public function init()
  {
    parent::init();

    $this->paramManager = new ParamManager();
  }

  public function actionClearVariants()
  {
    $this->paramManager->removeVariantsWithoutAssignment();
  }

  public function actionChangeType($paramNameId, $newType)
  {
    $this->paramManager->changeType($paramNameId, $newType);
  }
}