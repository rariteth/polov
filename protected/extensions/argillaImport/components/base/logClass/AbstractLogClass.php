<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.base.logClass.InterfaceLogClass');

class AbstractLogClass implements InterfaceLogClass
{
  protected $logger;

  public function __construct(FileLogManager $logger)
  {
    $this->logger = $logger;
  }
}