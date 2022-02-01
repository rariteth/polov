<?php

namespace argilla\modules\yandexYml\components;

use argilla\catalog\yml\activeRecord\Offer;
use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ParamName;
use argilla\catalog\yml\activeRecord\Product;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\repository\YmlRepositoryOffersInterface;
use argilla\core\buffer\Buffer;
use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\tests\dataMapper\DbConnectionFactory;
use argilla\modules\remainder\components\logisticRules\LogisticRuleFactory;
use argilla\modules\remainder\RemainderConfig;
use DaoProduct;
use http\Exception\RuntimeException;
use Yii, CDbCriteria;

Yii::import('share.components.product.ProductSqlIterator');

class YmlDbsRepository extends YmlRepository implements YmlRepositoryOffersInterface
{
  public $offerCondition = [
    'condition' => 't.visible = 1 and t.dump in('.\ProductDump::AVAILABLE.') and t.price > 0',

  ];
  
  public $productCondition = [
    'condition' => "t.xml = 1 AND t.archive = 0 and t.visible = 1 and t.dump in(".\ProductDump::AVAILABLE.")  and t.price > 0  AND t.weight != 0 AND t.dimensions != '' ",
  ];
  
}