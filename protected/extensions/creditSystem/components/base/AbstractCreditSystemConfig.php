<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractCreditSystemConfig
{
  protected $enabledDebugMode = false;

  protected $secret;

  protected $shopId;

  protected $url;

  protected $name;

  public function __construct($configFileName = null)
  {
    if( !$configFileName )
      return;

    $path = ImportHelper::createPath(GlobalConfig::instance()->frontendConfigPath, $configFileName);
    $simple = ImportHelper::createPath(Yii::getPathOfAlias('frontend.extensions.creditSystem'), $configFileName).'.sample';

    if( !file_exists($path) )
      copy($simple, $path);

    $config = require $path;
    $this->configure($config);
  }

  public function setDebugMode($debugMode)
  {
    $this->enabledDebugMode = boolval($debugMode);
  }

  public function isDebug()
  {
    return $this->enabledDebugMode;
  }

  public function setSecret($secret)
  {
    $this->secret = $secret;
  }

  public function getSecret()
  {
    return $this->secret;
  }

  public function setShopId($shopId)
  {
    $this->shopId = $shopId;
  }

  public function getShopId()
  {
    return $this->shopId;
  }

  public function getUrl()
  {
    return $this->url;
  }

  public function getName()
  {
    return $this->name;
  }

  abstract protected function configure(array $config);
}