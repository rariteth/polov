<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\retailCrm\components\RetailCrmXml;

/**
 * Class RetailCrmController
 */
class RetailCrmController extends FController
{
  protected function beforeAction($action)
  {
    Utils::yiiLogDisabled();

    return parent::beforeAction($action);
  }

  public function actionIcml()
  {
    $retailCrmXml = new RetailCrmXml();
    $retailCrmXml->buildXml();
    $retailCrmXml->renderXml();
  }
}