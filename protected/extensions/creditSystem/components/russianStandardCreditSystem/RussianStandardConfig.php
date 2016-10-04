<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class RussianStandardConfig extends AbstractCreditSystemConfig
{
  protected $url = 'https://www.onlinecredit.ru/sites/anketa/minipotreb.php';

  protected function configure(array $config)
  {
    if( $enabledDebugMode = Arr::get($config, 'debug') )
      $this->enabledDebugMode = $enabledDebugMode;

    if( $name = Arr::get($config, 'name') )
      $this->name = $name;

    if( $shopId = Arr::get($config, 'shopId') )
      $this->setShopId($shopId);
  }
}