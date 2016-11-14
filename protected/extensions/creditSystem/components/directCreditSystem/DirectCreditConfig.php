<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DirectCreditConfig extends AbstractCreditSystemConfig
{
  protected $url = '//api.direct-credit.ru/JsHttpRequest.js';

  protected $apiUrl = '//api.direct-credit.ru/dc.js';

  protected $cssUrl = '//api.direct-credit.ru/style.css';

  protected function configure(array $config)
  {
    if( $enabledDebugMode = Arr::get($config, 'debug') )
      $this->enabledDebugMode = $enabledDebugMode;

    if( $name = Arr::get($config, 'name') )
      $this->name = $name;

    if( $shopId = Arr::get($config, 'shopId') )
      $this->setShopId($shopId);
  }

  public function getApiUrl()
  {
    return $this->apiUrl;
  }

  public function getCssUrl()
  {
    return $this->cssUrl;
  }
}