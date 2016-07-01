<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregate
{
  /**
   * @var ConfigAttributeList
   */
  protected $configAttrList;

  /**
   * @var ImportDataProcessor
   */
  protected $importDataProcessor;

  public function __construct(ConfigAttributeList $configAttrList)
  {
    $this->configAttrList = $configAttrList;
    $this->importDataProcessor = new ImportDataProcessor();
  }

  public abstract function prepareData(array $data);
}