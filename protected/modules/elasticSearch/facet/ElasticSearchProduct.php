<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\facet;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\components\yiiElasticSearchExtended\Connection;

use argilla\elasticSearch\common\components\terms\TermBuilder;
use argilla\filter\components\FilterState;

use Yii, DaoFacet, Arr, CHtml;

class ElasticSearchProduct
{
  private $index = 'facet';

  private $type = 'product';


  public function __construct()
  {
    $this->client = Yii::app()->esConnection ?? new Connection();
    $this->client->enableProfiling = YII_DEBUG;

    $this->daoFacet = new DaoFacet();
  }





}
