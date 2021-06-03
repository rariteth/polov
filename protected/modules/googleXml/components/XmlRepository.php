<?php
namespace argilla\modules\googleXml\components;

use argilla\catalog\yml\activeRecord\Offer;
use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ParamName;
use argilla\catalog\yml\activeRecord\Product;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\repository\YmlRepositoryOffersInterface;
use argilla\modules\yandexYml\components\YmlRepository;
use Yii, CDbCriteria;

Yii::import('share.components.product.ProductSqlIterator');

class XmlRepository extends YmlRepository
{
  public $productCondition = [
    'condition' => "t.xml_google = 1 AND t.archive = 0 and t.visible = 1 and t.dump in(".\ProductDump::AVAILABLE.")  and t.price > 0",
  ];
}