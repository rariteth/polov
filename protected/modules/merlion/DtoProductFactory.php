<?php
namespace argilla\modules\merlion;

use argilla\catalog\dto\Product;
use argilla\import\component\data\DataValidator;
use argilla\modules\merlion\api\wsdlClasses\ItemsResult;

class DtoProductFactory implements DtoProductFactoryInterface
{
  private $validator;

  public function __construct()
  {
    $this->validator = new DataValidator();
  }

  /**
   * @param ItemsResult $datum
   *
   * @return Product
   */
  public function create($datum): Product
  {
    $product = new Product();
    $product->visible = 1;

    $product->syncId = 'merlion-'.$datum->getNo();
    $product->name = $datum->getName();
/*    $product->priceRaw = $this->validator->price($item[5]);
    $product->visible = $this->validator->int($item[6]);
    $product->url = $this->urlMap->generateUrlByName($product->name);
    $product->length = $this->validator->float($item[3]);
    $product->width = $this->validator->float($item[9]);
    $product->rapport = $this->validator->float($item[10]);
    $product->articul = $product->name;

    $this->fillDictionary($product, 'unit', Unit::class, $this->validator->clear($item[7]));
    $this->fillDictionary($product, 'widthUnit', SizeDictionary::class, $this->validator->clear($item[11]));
    $this->fillDictionary($product, 'rapportUnit', SizeDictionary::class, $this->validator->clear($item[13]));
    $this->fillDictionary($product, 'lengthUnit', SizeDictionary::class, $this->validator->clear($item[12]));

    $currency = $this->validator->clear($item[2]);
    $this->fillDictionary($product, 'currencyId', Currency::class, $currency);*/

    return $product;
  }

}