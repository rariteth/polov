<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BuyOnCreditConfig extends AbstractCreditSystemConfig
{
  protected $debugSecret = 'grid-secret-18y7r72a';

  protected $debugShopId = 'a06m00000018y7rAAA';

  protected $testUrl = 'https://form-test.kupivkredit.ru/sdk/v1/sdk.js';

  protected $url = 'https://form.kupivkredit.ru/sdk/v1/sdk.js';

  public function getSecret()
  {
    if( $this->isDebug() )
      return $this->debugSecret;

    return parent::getSecret();
  }

  public function getShopId()
  {
    if( $this->isDebug() )
      return $this->debugShopId;

    return parent::getShopId();
  }

  public function getUrl()
  {
    if( $this->isDebug() )
      return $this->testUrl;

    return parent::getUrl();
  }

  protected function configure(array $config)
  {
    if( $enabledDebugMode = Arr::get($config, 'debug') )
     $this->enabledDebugMode = $enabledDebugMode;

    if( $name = Arr::get($config, 'name') )
      $this->name = $name;

    if( $shopId = Arr::get($config, 'shopId') )
      $this->setShopId($shopId);

    if( $secret = Arr::get($config, 'secret') )
      $this->setSecret($secret);
  }
}