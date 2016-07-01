<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractCsvAggregatorConfig extends AbstractAggregatorConfig  implements InterfaceCsvAggregatorConfig
{
  protected $configSections;

  /**
   * @return CsvConfigSection[]
   */
  public function getConfigSections()
  {
    return $this->configSections;
  }

  public function addConfigSection(AbstractConfigSection $configSection)
  {
    $this->configSections[$configSection->getName()] = $configSection;
  }
}