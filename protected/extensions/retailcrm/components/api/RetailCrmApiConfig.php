<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\api;

use Yii;

class RetailCrmApiConfig
{
  public $debug = false;

  /**
   * @var string $url
   */
  protected $url;

  /**
   * @var string $apiKey
   */
  protected $apiKey;

  /**
   * @var boolean $enabled
   */
  protected $enabled;

  protected $idPrefix;

  protected $log;

  protected $site;

  protected $trace;

  public function __construct()
  {
    $this->configure();
  }

  public function getApiKey()
  {
    return $this->apiKey;
  }

  public function getUrl()
  {
    return $this->url;
  }

  public function isDisabled()
  {
    return !$this->enabled || $this->isDisabledByCookie();
  }

  public function isLog()
  {
    return $this->log;
  }

  public function isDisabledByCookie()
  {
    $retailCrm = Yii::app()->request->cookies['retailcrm'];

    return $retailCrm && $retailCrm->value === '0';
  }

  public function getSite()
  {
    return $this->site;
  }

  public function getIdPrefix()
  {
    return $this->idPrefix;
  }

  public function isTrace()
  {
    return $this->trace;
  }

  protected function configure()
  {
    $this->url = env('RETAILCRM_URL', 'https://demo.retailcrm.ru');
    $this->apiKey = env('RETAILCRM_API_KEY', 'T9DMPvuNt7FQJMszHUdG8Fkt6xHsqngH');
    $this->idPrefix = env('RETAILCRM_ID_PREFIX', '');
    $this->log = env('RETAILCRM_LOG', false);
    $this->debug = env('RETAILCRM_DEBUG', true);
    $this->site = env('RETAILCRM_SITE', env('APP_NAME'));
    $this->enabled = env('RETAILCRM_ENABLED', false);
    $this->trace = env('RETAILCRM_TRACE', false);
  }
}