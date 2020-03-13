<?php
namespace argilla\modules\merlion\components;

use argilla\modules\merlion\api\wsdlClasses\ArrayOfString;
use argilla\modules\merlion\api\wsdlClasses\getCatalog;
use argilla\modules\merlion\api\wsdlClasses\getItems;
use argilla\modules\merlion\api\wsdlClasses\getItemsAvail;
use argilla\modules\merlion\api\wsdlClasses\getItemsImages;
use argilla\modules\merlion\api\wsdlClasses\getItemsProperties;
use argilla\modules\merlion\api\wsdlClasses\MLService;
use argilla\modules\merlion\components\ConfigInterface;
use Exception;
use SoapFault;

class MerlionApi
{
  /** @var MLService  */
  protected $client;

  public function __construct(ConfigInterface $config)
  {
    $options = [
      'login' => implode('|', [$config->getClientCode(), $config->getLogin()]),
      'password' => $config->getPassword(),
      'encoding' => "UTF-8",
      'features' => SOAP_SINGLE_ELEMENT_ARRAYS
    ];

    $options['trace'] = 1;

    require \GlobalConfig::instance()->rootPath.'/protected/modules/merlion/wsdlClasses/autoload.php';

    $this->client = new MLService($options, $config->getWsdlUrl());
  }

  public function getCatalog(string $categoryId = "")
  {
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

  public function getProductsPage($categoryId, $page, $pageSize = 500, $lastModified = null)
  {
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

  public function getParametersPage($productIdList, $page, $pageSize = 500, $lastModified = null)
  {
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

  public function getRemainders(array $productIdList)
  {
    return $this->client->getItemsAvail(new getItemsAvail(
      null,
      null,
      null,
      null,
      $this->toArrayString($productIdList)
    ))->getGetItemsAvailResult()->getItem();
  }

  public function getImages(array $productIdList)
  {
    return $this->client->getItemsImages(new getItemsImages(
      null,
      $this->toArrayString($productIdList),
      null,
      null,
      null
    ))
      ->getGetItemsImagesResult()
      ->getItem();
  }

  private function toArrayString(array $array)
  {
    $arrayString = new ArrayOfString();
    $arrayString->setItem($array);

    return $arrayString;
  }
}