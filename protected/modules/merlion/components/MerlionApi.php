<?php
namespace argilla\modules\merlion\components;

use argilla\modules\merlion\api\wsdlClasses\ArrayOfString;
use argilla\modules\merlion\api\wsdlClasses\getCatalog;
use argilla\modules\merlion\api\wsdlClasses\getItems;
use argilla\modules\merlion\api\wsdlClasses\getItemsAvail;
use argilla\modules\merlion\api\wsdlClasses\getItemsImages;
use argilla\modules\merlion\api\wsdlClasses\getItemsProperties;
use argilla\modules\merlion\api\wsdlClasses\getItemsPropertiesSections;
use argilla\modules\merlion\api\wsdlClasses\MLService;
use Exception;
use SoapFault;

class MerlionApi
{
  /** @var MLService  */
  protected $client;

  private $lastRequestTime;

  private $requestCounter;

  public function __construct(ConfigInterface $config)
  {
    $options = [
      'login' => implode('|', [$config->getClientCode(), $config->getLogin()]),
      'password' => $config->getPassword(),
      'encoding' => "UTF-8",
      'features' => SOAP_SINGLE_ELEMENT_ARRAYS
    ];

    $options['trace'] = 1;

    require_once \GlobalConfig::instance()->rootPath.'/protected/modules/merlion/wsdlClasses/autoload.php';

    $this->client = new MLService($options, $config->getWsdlUrl());
  }

  public function getCatalog(string $categoryId = "")
  {
    $this->senderLimit(3);
    try
    {
      $result = $this->client->getCatalog(new getCatalog($categoryId));
      return $result->getGetCatalogResult()->getItem();
    }
    catch(SoapFault $exception)
    {
      echo $exception->faultstring;
    }
    catch(Exception $exception)
    {
      echo "ЗАПРОС:\n" . $this->client->__getLastResponse() . "\n";
    }

    return null;
  }

  public function getProducts($categoryId, $page = 0, $pageSize = null, $lastModified = null)
  {
    $this->senderLimit(3);
    $response = $this->client->getItems(new getItems(
      $categoryId,
      null,
      null,
      $page,
      $pageSize,
      $lastModified
    ));

    return $response->getGetItemsResult()->getItem();
  }

  public function getProperties($productIdList, $page = 0, $pageSize = null, $lastModified = null)
  {
    $this->senderLimit(3);
    return $this->client->getItemsProperties(new getItemsProperties(
      null,
      $this->toArrayString($productIdList),
      $page,
      $pageSize,
      $lastModified
    ))
      ->getGetItemsPropertiesResult()
      ->getItem();
  }

  public function getPropertiesSections($propertySectionId = "")
  {
    $this->senderLimit(3);
    return $this->client->getItemsPropertiesSections(new getItemsPropertiesSections($propertySectionId))
      ->getGetItemsPropertiesSectionsResult()
      ->getItem();
  }

  public function getDumpAndPrice(array $productIdList)
  {
    $this->senderLimit(3);
    return $this->client->getItemsAvail(new getItemsAvail(
      null,
      null,
      null,
      null,
      $this->toArrayString($productIdList)
    ))->getGetItemsAvailResult()->getItem();
  }

  public function getImages(array $productIdList, $page = null, $pageSize = null, $lastModified = null)
  {
    $this->senderLimit(3);
    return $this->client->getItemsImages(new getItemsImages(
      null,
      $this->toArrayString($productIdList),
      $page,
      $pageSize,
      $lastModified
    ))
      ->getGetItemsImagesResult()
      ->getItem();
  }

  /**
   * При обращении к API разрешается обращаться не чаще 10 запросов в секунду с одного IP.
   *
   * @param int $operationOnSecond
   */
  private function senderLimit($operationOnSecond = 10)
  {
    usleep(350000);
/*    $currentTime = microtime(true);

    if( ($this->requestCounter + 1) == $operationOnSecond)
    {
      $delta = $currentTime - $this->lastRequestTime;

      if( $delta > 1 )
      {
        $this->requestCounter = 0;
        $this->lastRequestTime = $currentTime;
      }
      else
      {
        $sleep = (1 - $delta) * 1000000;
        usleep($sleep);
      }
    }

    $this->requestCounter++;

    if( is_null($this->lastRequestTime) )
      $this->lastRequestTime = $currentTime;*/
  }

  private function toArrayString(array $array)
  {
    $arrayString = new ArrayOfString();
    $arrayString->setItem($array);

    return $arrayString;
  }
}