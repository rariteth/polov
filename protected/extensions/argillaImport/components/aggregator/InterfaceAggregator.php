<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface InterfaceAggregator
{
  public function setWriter(InterfaceWriter $writer);

  public function setConfig(AbstractAggregatorConfig $config);

  /**
   * @return AbstractAggregatorConfig
   */
  public function getConfig();

  public function init();

  public function start();

  public function collectData(AggregatorContainer $container);

  public function finish();
}